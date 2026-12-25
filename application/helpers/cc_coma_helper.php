<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pure presentation & catalog helpers for COMA (Connect Monthly Award).
 * Zero DB calls so unit tests can exercise every formatter and category definition deterministically.
 */

if (!function_exists('cc_coma_category_definitions')) {
    function cc_coma_category_definitions()
    {
        return array(
            array(
                'key'         => 'top_recruiter',
                'title'       => 'Top Recruiter',
                'subtitle'    => '',
                'icon'        => 'users',
                'description' => 'Advisor dengan pencapaian rekrutmen & penambahan anggota baru terbanyak.',
                'unit'        => 'rekrut',
            ),
            array(
                'key'         => 'top_producer',
                'title'       => 'Top Producer',
                'subtitle'    => '',
                'icon'        => 'money_bag',
                'description' => 'Advisor dengan total produksi Weighted APE tertinggi pada periode berjalan.',
                'unit'        => 'ape',
            ),
            array(
                'key'         => 'top_growth',
                'title'       => 'Top Growth',
                'subtitle'    => '(APE)',
                'icon'        => 'chart_up',
                'description' => 'Advisor dengan pertumbuhan peningkatan Weighted APE terbesar dibanding periode sebelumnya.',
                'unit'        => 'ape_delta',
            ),
            array(
                'key'         => 'top_discipline',
                'title'       => 'Top Discipline',
                'subtitle'    => '(Attendance)',
                'icon'        => 'calendar_check',
                'description' => 'Advisor paling disiplin hadir pada agenda, training, dan sesi agensi.',
                'unit'        => 'hadir',
            ),
            array(
                'key'         => 'top_activity',
                'title'       => 'Top Activity',
                'subtitle'    => '(Outreach)',
                'icon'        => 'target',
                'description' => 'Advisor paling aktif melakukan outreach, submit progress, dan aktivitas lapangan.',
                'unit'        => 'aktivitas',
            ),
            array(
                'key'         => 'top_consistency',
                'title'       => 'Top Consistency',
                'subtitle'    => '(Monthly)',
                'icon'        => 'star',
                'description' => 'Advisor dengan konsistensi hari aktif harian tertinggi sepanjang bulan.',
                'unit'        => 'hari aktif',
            ),
            array(
                'key'         => 'top_collaborate',
                'title'       => 'Top Collaborate',
                'subtitle'    => '(Team support)',
                'icon'        => 'handshake',
                'description' => 'Advisor dengan kontribusi referral dan kolaborasi dukungan tim paling aktif.',
                'unit'        => 'kolaborasi',
            ),
            array(
                'key'         => 'top_leader',
                'title'       => 'Top Leader',
                'subtitle'    => '(Development)',
                'icon'        => 'wing',
                'description' => 'Leader unit dengan total pencapaian tim dan pengembangan advisor terbaik.',
                'unit'        => 'ape',
            ),
            array(
                'key'         => 'top_momentum',
                'title'       => 'Top Momentum',
                'subtitle'    => '(Improvement)',
                'icon'        => 'flame',
                'description' => 'Advisor dengan jumlah closing case dan momentum produksi tertinggi.',
                'unit'        => 'case',
            ),
            array(
                'key'         => 'top_servant',
                'title'       => 'Top Servant',
                'subtitle'    => '(Client Core)',
                'icon'        => 'heart',
                'description' => 'Advisor paling aktif melayani nasabah melalui Financial Check, Review Polis, dan Klaim.',
                'unit'        => 'layanan',
            ),
            array(
                'key'         => 'top_innovation',
                'title'       => 'Top Innovation',
                'subtitle'    => '(Idea & Initiative)',
                'icon'        => 'bulb',
                'description' => 'Advisor dengan inisiatif penggunaan Connect AI, Try Me, dan refleksi tertinggi.',
                'unit'        => 'sesi',
            ),
            array(
                'key'         => 'top_influencer',
                'title'       => 'Top Influencer',
                'subtitle'    => '(Community Impact)',
                'icon'        => 'fire_spark',
                'description' => 'Advisor dengan dampak komunitas dan perolehan poin kontribusi tertinggi.',
                'unit'        => 'XP',
            ),
        );
    }
}

if (!function_exists('cc_coma_title_case')) {
    function cc_coma_title_case($name)
    {
        $clean = trim(preg_replace('/\s+/', ' ', (string) $name));
        if ($clean === '') {
            return '-';
        }
        $lower = function_exists('mb_strtolower') ? mb_strtolower($clean, 'UTF-8') : strtolower($clean);
        return function_exists('mb_convert_case')
            ? mb_convert_case($lower, MB_CASE_TITLE, 'UTF-8')
            : ucwords($lower);
    }
}

if (!function_exists('cc_coma_format_short_name')) {
    /**
     * Format full advisor name into compact Figma pill display ("Gina S", "Lina L", "Dendy").
     */
    function cc_coma_format_short_name($name)
    {
        $tc = cc_coma_title_case($name);
        if ($tc === '-') {
            return '-';
        }
        $parts = preg_split('/\s+/', $tc);
        $parts = array_values(array_filter($parts, function ($p) {
            return trim((string) $p, ".,- ") !== '';
        }));
        if (empty($parts)) {
            return $tc;
        }
        if (count($parts) === 1) {
            return $parts[0];
        }
        $first = $parts[0];
        $second = trim($parts[1], ".,- ");
        $initial = function_exists('mb_substr') ? mb_substr($second, 0, 1, 'UTF-8') : substr($second, 0, 1);
        $initial = function_exists('mb_strtoupper') ? mb_strtoupper($initial, 'UTF-8') : strtoupper($initial);
        return $first . ' ' . $initial;
    }
}

if (!function_exists('cc_coma_initials')) {
    function cc_coma_initials($name)
    {
        $tc = cc_coma_title_case($name);
        if ($tc === '-') {
            return '?';
        }
        $parts = preg_split('/\s+/', $tc);
        $out = '';
        foreach ($parts as $p) {
            $p = trim((string) $p, ".,- ");
            if ($p === '') {
                continue;
            }
            $ch = function_exists('mb_substr') ? mb_substr($p, 0, 1, 'UTF-8') : substr($p, 0, 1);
            $out .= function_exists('mb_strtoupper') ? mb_strtoupper($ch, 'UTF-8') : strtoupper($ch);
            if (strlen($out) >= 2) {
                break;
            }
        }
        return $out !== '' ? $out : '?';
    }
}

if (!function_exists('cc_coma_format_date_id')) {
    function cc_coma_format_date_id($dateStr)
    {
        $raw = trim((string) $dateStr);
        $months = array(
            1  => 'Jan', 2  => 'Feb', 3  => 'Mar', 4  => 'Apr',
            5  => 'Mei', 6  => 'Jun', 7  => 'Jul', 8  => 'Agu',
            9  => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        );
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})/', $raw, $m)) {
            $yr = (int) $m[1];
            $mo = (int) $m[2];
            $dy = (int) $m[3];
            return $dy . ' ' . ($months[$mo] ?? $m[2]) . ' ' . $yr;
        }
        if (preg_match('/^(\d{4})-(\d{2})$/', $raw, $m)) {
            $yr = (int) $m[1];
            $mo = (int) $m[2];
            return ($months[$mo] ?? $m[2]) . ' ' . $yr;
        }
        return $raw !== '' ? $raw : date('d M Y');
    }
}

if (!function_exists('cc_coma_format_metric')) {
    function cc_coma_format_metric($value, $unit)
    {
        $v = (float) $value;
        if ($unit === 'ape' || $unit === 'ape_delta') {
            $prefix = ($unit === 'ape_delta' && $v > 0) ? '+Rp ' : 'Rp ';
            $abs = abs($v);
            if ($abs >= 1000000000.0) {
                return $prefix . number_format($abs / 1000000000.0, 2, ',', '.') . ' M APE';
            }
            if ($abs >= 1000000.0) {
                return $prefix . number_format($abs / 1000000.0, 1, ',', '.') . ' Jt APE';
            }
            return $prefix . number_format($abs, 0, ',', '.') . ' APE';
        }
        if ($unit === 'case') {
            $formatted = (floor($v) == $v) ? number_format($v, 0, ',', '.') : number_format($v, 1, ',', '.');
            return $formatted . ' case';
        }
        if ($unit === 'XP') {
            return number_format((int) round($v), 0, ',', '.') . ' XP';
        }
        return number_format((int) round($v), 0, ',', '.') . ' ' . $unit;
    }
}

if (!function_exists('cc_coma_icon_svg')) {
    function cc_coma_icon_svg($iconKey)
    {
        switch ((string) $iconKey) {
            case 'users':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="9" cy="7.5" r="3"/><path d="M3 18.5c0-2.8 2.6-4.5 6-4.5s6 1.7 6 4.5V20H3v-1.5Z"/><circle cx="16.8" cy="8.8" r="2.4"/><path d="M15.6 13.8c2.6.4 5.4 1.8 5.4 4.7V20h-4.5v-1.6c0-1.9-.7-3.4-1.9-4.5.3-.1.6-.1 1-.1Z"/></svg>';
            case 'money_bag':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 3h6l-1.3 2.7h-3.4L9 3Zm-1.2 4.2h8.4c2.8 2 4.3 5 4.3 8.1 0 3.4-2.5 5.7-8.5 5.7S3.5 18.7 3.5 15.3c0-3.1 1.5-6.1 4.3-8.1Zm4.2 3.1a.9.9 0 0 0-.9.9v.5c-1.1.2-1.9 1-1.9 2 0 1.2.9 1.8 2.2 2.1.8.2 1.1.4 1.1.8s-.4.7-1 .7c-.6 0-1.1-.2-1.5-.6l-.8 1c.5.5 1.2.8 1.9.9v.6a.9.9 0 0 0 1.8 0v-.6c1.2-.2 2-1 2-2.1 0-1.2-.8-1.9-2.2-2.2-.8-.2-1.1-.4-1.1-.8 0-.4.4-.6.9-.6.5 0 .9.2 1.3.5l.8-1a2.8 2.8 0 0 0-1.7-.7v-.5a.9.9 0 0 0-.9-.9Z"/></svg>';
            case 'chart_up':
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19v-5M9.5 19v-8M15 19v-5.5M20 19v-9"/><path d="M4 10.5l5.5-4 4.5 2.5L20 4"/><path d="M16.5 4H20v3.5"/></svg>';
            case 'calendar_check':
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M8 2.5v4M16 2.5v4M3 9.5h18"/><path d="M8.5 15.2l2.3 2.3 4.7-4.7"/></svg>';
            case 'target':
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11.5" cy="12.5" r="7.5"/><circle cx="11.5" cy="12.5" r="4"/><circle cx="11.5" cy="12.5" r="1.2" fill="currentColor"/><path d="M16.5 7.5L21 3M17.5 3H21v3.5"/></svg>';
            case 'star':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.4l2.9 5.9 6.5.9-4.7 4.6 1.1 6.5L12 17.2 6.2 20.3l1.1-6.5-4.7-4.6 6.5-.9L12 2.4Z"/></svg>';
            case 'handshake':
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 12.5l4-4 3.2 1.2 3.8-2.2 3.5 1 4.5 4-2.5 2.8-3.8-2.2-1.8 1.5-2.5-.8-2.4 2.4-6-3.7Z"/><path d="M8.5 15.2l2.2 2.2M11 16.5l1.8 1.8M13.6 15.6l1.7 1.7"/></svg>';
            case 'wing':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M3 16.5c4.5-1.2 8.2-4.6 11.4-9.5 2.4-.5 4.9-.2 6.6.8-2.6 2.1-4.8 4.4-6.7 7 2.2-.2 4.3.2 6.2 1.1-3.4 2.2-7.5 3.1-12 2.7-2.2-.2-4-.9-5.5-2.1Z"/></svg>';
            case 'flame':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.5 2.2c2.8 4.6-1 8.1-2.8 10.6-1.4 2-.8 4.5 1.3 5.6-.8-1.7-.1-3.5 1.4-4.5.4 2.5 2.8 3.6 3.1 6.3.2 1.5-.7 2.8-2.1 3.5 4.4-.6 7.8-4.3 7.8-9 0-2.9-1.3-5.6-3.4-7.5.2 2-1.1 3.6-2.6 4.1 1.4-3.3.8-6.9-2.7-9.1ZM12 22c-4.7 0-8.2-3.5-8.2-8.2 0-3.7 2.4-6.7 5-9.2 1.6-1.5 2.7-3.3 2.6-5.5 3.9 1.9 5 5.6 3.6 8.9 1.3-.7 2.3-2.3 2.2-4.3 2.5 2.1 4 5.3 4 8.6C21.2 17.7 17.1 22 12 22Z"/></svg>';
            case 'heart':
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 21.2l-1.4-1.3C5.4 15.2 2 12.1 2 8.3 2 5.2 4.4 2.8 7.5 2.8c1.8 0 3.5.8 4.5 2.2 1-1.4 2.7-2.2 4.5-2.2 3.1 0 5.5 2.4 5.5 5.5 0 3.8-3.4 6.9-8.6 11.6L12 21.2Z"/></svg>';
            case 'bulb':
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.5 10.9c.7.5 1.1 1.3 1.2 2.1h4.6c.1-.8.5-1.6 1.2-2.1A6 6 0 0 0 12 3Z"/><path d="M12 1v1M4.2 4.2l.8.8M19.8 4.2l-.8.8M2 10h1M21 10h1"/></svg>';
            case 'fire_spark':
            default:
                return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.2 2.4c.5 3.5-1.7 5.6-3.3 7.4-1.5 1.7-2.4 3.5-2.4 5.6 0 3.6 2.8 6.4 6.3 6.4 3.7 0 6.7-2.9 6.7-6.7 0-2.9-1.5-5.6-3.9-7.4.1 1.7-.7 3.1-2 3.9 1-2.9.6-6.2-1.4-9.2Zm.3 16.5c-1.8 0-3.1-1.3-3.1-3 0-1.2.6-2.3 1.7-3.4-.1 1 .4 1.8 1.2 2.2.4-1 .9-1.8 1.8-2.4.7 1.1 1.4 2.1 1.4 3.5 0 1.8-1.2 3.1-3 3.1Z"/></svg>';
        }
    }
}
