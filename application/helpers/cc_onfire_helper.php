<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Connect Collaborate — ON FIRE (Momentum, Pencapaian & Para Achiever) Helper
 *
 * Pure deterministic calculations for target normalization, achievement percentage,
 * tier state ('achieved' | 'progress' | 'zero'), Indonesian date labels, and name formatting.
 */

if (!function_exists('cc_onfire_resolve_ape_target')) {
    /**
     * Normalizes momentum.jml_ape target to match fact_agent_production.weighted_ape scale (IDR).
     * Backend admin stores targets either in thousands (e.g. 100000 = Rp 100,000,000) or full IDR.
     */
    function cc_onfire_resolve_ape_target($rawApeTarget, $maxObservedApe = 0.0)
    {
        $raw = (float) $rawApeTarget;
        if ($raw <= 0.0) {
            return 100000000.0;
        }
        if ($raw < 1000000.0 && (float) $maxObservedApe >= 1000000.0) {
            return $raw * 1000.0;
        }
        return $raw;
    }
}

if (!function_exists('cc_onfire_compute_row')) {
    function cc_onfire_compute_row($rank, $agentName, $weightedApe, $weightedCase, $apeTarget, $caseTarget = 0, $photoUrl = '', $agentCode = '', $community = '')
    {
        $ape = max(0.0, (float) $weightedApe);
        $cases = max(0.0, (float) $weightedCase);
        $targetApe = max(1.0, (float) $apeTarget);

        $rawPct = ($ape / $targetApe) * 100.0;
        $achieved = ($rawPct >= 100.0);
        if ($achieved) {
            $pct = 100;
            $state = 'achieved';
        } elseif ($rawPct > 0.0) {
            $pct = (int) round($rawPct);
            if ($pct < 1) {
                $pct = 1;
            }
            if ($pct > 99) {
                $pct = 99;
            }
            $state = 'progress';
        } else {
            $pct = 0;
            $state = 'zero';
        }

        $cleanName = trim((string) $agentName);
        if ($cleanName !== '' && strtoupper($cleanName) === $cleanName) {
            $cleanName = ucwords(strtolower($cleanName));
        }

        return array(
            'rank'          => (int) $rank,
            'agent_code'    => trim((string) $agentCode),
            'agent_name'    => $cleanName !== '' ? $cleanName : 'Advisor',
            'community'     => trim((string) $community),
            'weighted_ape'  => $ape,
            'weighted_case' => $cases,
            'pct'           => $pct,
            'achieved'      => $achieved,
            'state'         => $state,
            'photo_url'     => trim((string) $photoUrl),
        );
    }
}

if (!function_exists('cc_onfire_format_date_id')) {
    function cc_onfire_format_date_id($isoDate)
    {
        $ts = strtotime((string) $isoDate);
        if (!$ts) {
            return date('d M Y');
        }
        $months = array(
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        );
        $d = (int) date('j', $ts);
        $m = (int) date('n', $ts);
        $y = (int) date('Y', $ts);
        return $d . ' ' . (isset($months[$m]) ? $months[$m] : date('M', $ts)) . ' ' . $y;
    }
}
