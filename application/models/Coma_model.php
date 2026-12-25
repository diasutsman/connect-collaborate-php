<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Live MySQL data model for COMA (Connect Monthly Award).
 * Computes all 12 award categories strictly from live DB records (zero mock/hardcoded winners).
 */
class Coma_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('cc_coma');
    }

    /**
     * Collect real selectable YYYY-MM periods across attendance, production, and client service tables.
     */
    public function get_available_periods()
    {
        $monthDates = array();

        if ($this->db->table_exists('attendance')) {
            $q = $this->db->query(
                "SELECT DATE_FORMAT(attendanceDt, '%Y-%m') AS ym, MAX(DATE(attendanceDt)) AS max_dt
                 FROM attendance
                 WHERE attendanceDt >= '2024-01-01' AND attendanceDt <= '2027-12-31'
                 GROUP BY ym"
            );
            foreach (($q ? $q->result() : array()) as $r) {
                $ym = (string) $r->ym;
                if ($ym !== '' && (!isset($monthDates[$ym]) || (string) $r->max_dt > $monthDates[$ym])) {
                    $monthDates[$ym] = (string) $r->max_dt;
                }
            }
        }

        if ($this->db->table_exists('dim_time_period') && $this->db->table_exists('fact_agent_production')) {
            $q = $this->db->query(
                "SELECT DATE_FORMAT(p.as_of_date, '%Y-%m') AS ym, MAX(p.as_of_date) AS max_dt
                 FROM dim_time_period p
                 INNER JOIN fact_agent_production f ON f.period_id = p.period_id
                 WHERE p.as_of_date >= '2024-01-01'
                 GROUP BY ym
                 HAVING COUNT(f.fact_id) > 0"
            );
            foreach (($q ? $q->result() : array()) as $r) {
                $ym = (string) $r->ym;
                if ($ym !== '' && (!isset($monthDates[$ym]) || (string) $r->max_dt > $monthDates[$ym])) {
                    $monthDates[$ym] = (string) $r->max_dt;
                }
            }
        }

        if (empty($monthDates)) {
            $curYm = date('Y-m');
            $monthDates[$curYm] = date('Y-m-d');
        }

        krsort($monthDates);
        $out = array();
        foreach ($monthDates as $ym => $maxDt) {
            $out[] = array(
                'ym'          => $ym,
                'as_of_date'  => $maxDt,
                'date_label'  => cc_coma_format_date_id($maxDt),
                'month_label' => cc_coma_format_date_id($ym),
            );
        }
        return $out;
    }

    /**
     * Resolve production snapshot period_id (YTD preferred, falling back to latest available up to $ymEndDate).
     */
    private function resolve_production_periods($ymEndDate)
    {
        if (!$this->db->table_exists('dim_time_period') || !$this->db->table_exists('fact_agent_production')) {
            return array('current' => null, 'previous' => null);
        }

        $q = $this->db->query(
            "SELECT p.period_id, p.as_of_date, p.period_type, COUNT(f.fact_id) AS cnt
             FROM dim_time_period p
             INNER JOIN fact_agent_production f ON f.period_id = p.period_id
             WHERE f.weighted_ape > 0
             GROUP BY p.period_id, p.as_of_date, p.period_type
             HAVING COUNT(f.fact_id) > 0
             ORDER BY p.as_of_date DESC,
                      CASE WHEN p.period_type = 'YTD' THEN 0 ELSE 1 END ASC,
                      p.period_id DESC"
        );
        $all = $q ? $q->result() : array();
        if (empty($all)) {
            return array('current' => null, 'previous' => null);
        }

        // Deduplicate by as_of_date (keep YTD row per snapshot date)
        $byDate = array();
        foreach ($all as $row) {
            $d = (string) $row->as_of_date;
            if (!isset($byDate[$d])) {
                $byDate[$d] = $row;
            }
        }
        $snapshots = array_values($byDate);

        $currentIdx = 0;
        foreach ($snapshots as $idx => $snap) {
            if ((string) $snap->as_of_date <= $ymEndDate) {
                $currentIdx = $idx;
                break;
            }
        }

        $current = $snapshots[$currentIdx];
        $previous = isset($snapshots[$currentIdx + 1]) ? $snapshots[$currentIdx + 1] : null;
        return array('current' => $current, 'previous' => $previous);
    }

    private function resolve_photo_url($photoFile)
    {
        $pf = trim((string) $photoFile);
        if ($pf !== '' && is_file(FCPATH . 'uploads/profile/' . $pf)) {
            return base_url('uploads/profile/' . $pf);
        }
        return '';
    }

    private function format_entries($rows, $unit, $scopeLabel)
    {
        $entries = array();
        $rank = 1;
        foreach ($rows as $r) {
            $rawName = trim((string) ($r->display_name ?? ''));
            if ($rawName === '') {
                continue;
            }
            $metricVal = (float) ($r->metric_val ?? 0);
            $entries[] = array(
                'rank'         => $rank,
                'full_name'    => cc_coma_title_case($rawName),
                'short_name'   => cc_coma_format_short_name($rawName),
                'initials'     => cc_coma_initials($rawName),
                'photo_url'    => $this->resolve_photo_url($r->photo_file ?? ''),
                'metric_val'   => $metricVal,
                'metric_label' => cc_coma_format_metric($metricVal, $unit),
                'scope_label'  => $scopeLabel,
                'agent_code'   => trim((string) ($r->agent_code ?? '')),
            );
            $rank++;
        }
        return $entries;
    }

    /**
     * Run a monthly query first; if zero records exist for that specific month, fall back to cumulative query up to $ymEnd.
     */
    private function query_monthly_or_cumulative($sqlMonth, $paramsMonth, $sqlCum, $paramsCum, $unit, $monthLabel)
    {
        $q1 = $this->db->query($sqlMonth, $paramsMonth);
        $r1 = $q1 ? $q1->result() : array();
        if (!empty($r1)) {
            return $this->format_entries($r1, $unit, 'Periode ' . $monthLabel);
        }
        $q2 = $this->db->query($sqlCum, $paramsCum);
        $r2 = $q2 ? $q2->result() : array();
        return $this->format_entries($r2, $unit, 'Akumulasi s/d ' . $monthLabel);
    }

    public function get_awards_board($requestedYm = '')
    {
        $periods = $this->get_available_periods();
        $selectedIdx = 0;
        $req = trim((string) $requestedYm);
        if ($req !== '') {
            foreach ($periods as $idx => $p) {
                if ($p['ym'] === $req) {
                    $selectedIdx = $idx;
                    break;
                }
            }
        }

        $selected = $periods[$selectedIdx];
        $ym = $selected['ym'];
        $ymStart = $ym . '-01 00:00:00';
        $ymEndDate = date('Y-m-t', strtotime($ym . '-01'));
        $ymEnd = $ymEndDate . ' 23:59:59';
        $monthLabel = $selected['month_label'];

        // Periods are sorted DESC: index + 1 is older (prev `<`), index - 1 is newer (next `>`)
        $prevPeriod = isset($periods[$selectedIdx + 1]) ? $periods[$selectedIdx + 1] : null;
        $nextPeriod = isset($periods[$selectedIdx - 1]) ? $periods[$selectedIdx - 1] : null;

        $prodPeriods = $this->resolve_production_periods($ymEndDate);
        $curProd = $prodPeriods['current'];
        $prevProd = $prodPeriods['previous'];
        $curProdId = $curProd ? (int) $curProd->period_id : 0;
        $prevProdId = $prevProd ? (int) $prevProd->period_id : 0;
        $prodScopeLabel = $curProd ? ('Produksi ' . cc_coma_format_date_id($curProd->as_of_date)) : ('Periode ' . $monthLabel);

        $photoSubqueryByAgent = "(
            SELECT u.Photo
            FROM user_web u
            WHERE u.Photo IS NOT NULL AND u.Photo <> ''
              AND ((u.agent_code <> '' AND u.agent_code = d.agent_code)
                   OR LOWER(TRIM(u.employee_name)) = LOWER(TRIM(d.agent_name)))
            ORDER BY CASE WHEN u.agent_code = d.agent_code THEN 0 ELSE 1 END, u.userID ASC
            LIMIT 1
        )";

        $rankings = array();

        // 1. Top Recruiter (advisors recruiting most members via advisorID)
        $rankings['top_recruiter'] = $this->query_monthly_or_cumulative(
            "SELECT a.employee_name AS display_name, a.Photo AS photo_file, a.agent_code, COUNT(m.userID) AS metric_val
             FROM user_web m
             INNER JOIN user_web a ON a.userID = m.advisorID
             WHERE m.advisorID IS NOT NULL AND m.advisorID > 0
               AND a.employee_name IS NOT NULL AND TRIM(a.employee_name) <> ''
               AND m.last_update BETWEEN ? AND ?
             GROUP BY a.userID, a.employee_name, a.Photo, a.agent_code
             HAVING COUNT(m.userID) > 0
             ORDER BY metric_val DESC, a.userID ASC
             LIMIT 3",
            array($ymStart, $ymEnd),
            "SELECT a.employee_name AS display_name, a.Photo AS photo_file, a.agent_code, COUNT(m.userID) AS metric_val
             FROM user_web m
             INNER JOIN user_web a ON a.userID = m.advisorID
             WHERE m.advisorID IS NOT NULL AND m.advisorID > 0
               AND a.employee_name IS NOT NULL AND TRIM(a.employee_name) <> ''
               AND (m.last_update IS NULL OR m.last_update <= ?)
             GROUP BY a.userID, a.employee_name, a.Photo, a.agent_code
             HAVING COUNT(m.userID) > 0
             ORDER BY metric_val DESC, a.userID ASC
             LIMIT 3",
            array($ymEnd),
            'rekrut',
            $monthLabel
        );

        // 2. Top Producer (highest Weighted APE in resolved production period)
        if ($curProdId > 0) {
            $q = $this->db->query(
                "SELECT d.agent_name AS display_name, d.agent_code, {$photoSubqueryByAgent} AS photo_file, f.weighted_ape AS metric_val
                 FROM fact_agent_production f
                 INNER JOIN dim_agent d ON d.agent_id = f.agent_id
                 WHERE f.period_id = ? AND f.weighted_ape > 0
                 ORDER BY f.weighted_ape DESC, f.weighted_case DESC, d.agent_name ASC
                 LIMIT 3",
                array($curProdId)
            );
            $rankings['top_producer'] = $this->format_entries($q ? $q->result() : array(), 'ape', $prodScopeLabel);
        } else {
            $rankings['top_producer'] = array();
        }

        // 3. Top Growth (APE) (highest positive APE improvement over prior snapshot)
        if ($curProdId > 0 && $prevProdId > 0) {
            // Prefer agents with positive prior APE to spotlight true growth; fall back to all positive deltas
            $q = $this->db->query(
                "SELECT d.agent_name AS display_name, d.agent_code, {$photoSubqueryByAgent} AS photo_file,
                        (f1.weighted_ape - f0.weighted_ape) AS metric_val
                 FROM fact_agent_production f1
                 INNER JOIN fact_agent_production f0 ON f0.agent_id = f1.agent_id AND f0.period_id = ?
                 INNER JOIN dim_agent d ON d.agent_id = f1.agent_id
                 WHERE f1.period_id = ? AND f0.weighted_ape > 0 AND f1.weighted_ape > f0.weighted_ape
                 ORDER BY metric_val DESC, f1.weighted_ape DESC
                 LIMIT 3",
                array($prevProdId, $curProdId)
            );
            $growthRows = $q ? $q->result() : array();
            if (empty($growthRows)) {
                $q2 = $this->db->query(
                    "SELECT d.agent_name AS display_name, d.agent_code, {$photoSubqueryByAgent} AS photo_file,
                            (f1.weighted_ape - COALESCE(f0.weighted_ape, 0)) AS metric_val
                     FROM fact_agent_production f1
                     LEFT JOIN fact_agent_production f0 ON f0.agent_id = f1.agent_id AND f0.period_id = ?
                     INNER JOIN dim_agent d ON d.agent_id = f1.agent_id
                     WHERE f1.period_id = ? AND (f1.weighted_ape - COALESCE(f0.weighted_ape, 0)) > 0
                     ORDER BY metric_val DESC, f1.weighted_case DESC
                     LIMIT 3",
                    array($prevProdId, $curProdId)
                );
                $growthRows = $q2 ? $q2->result() : array();
            }
            $rankings['top_growth'] = $this->format_entries($growthRows, 'ape_delta', $prodScopeLabel);
        } else {
            $rankings['top_growth'] = $rankings['top_producer'];
        }

        // 4. Top Discipline (Attendance)
        if ($this->db->table_exists('attendance')) {
            $rankings['top_discipline'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code,
                        COUNT(DISTINCT DATE(a.attendanceDt)) AS metric_val, COUNT(*) AS raw_cnt
                 FROM attendance a
                 INNER JOIN user_web u ON u.userID = a.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND a.attendanceDt BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, raw_cnt DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code,
                        COUNT(DISTINCT DATE(a.attendanceDt)) AS metric_val, COUNT(*) AS raw_cnt
                 FROM attendance a
                 INNER JOIN user_web u ON u.userID = a.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND a.attendanceDt <= ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, raw_cnt DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'hari',
                $monthLabel
            );
        } else {
            $rankings['top_discipline'] = array();
        }

        // 5. Top Activity (Outreach: mission progress + habit logs)
        if ($this->db->table_exists('progress')) {
            $rankings['top_activity'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(p.progressID) AS metric_val
                 FROM progress p
                 INNER JOIN user_web u ON u.userID = p.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND p.progressDt BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(p.progressID) AS metric_val
                 FROM progress p
                 INNER JOIN user_web u ON u.userID = p.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND p.progressDt <= ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'aktivitas',
                $monthLabel
            );
        } else {
            $rankings['top_activity'] = array();
        }

        // 6. Top Consistency (Monthly active engagement across user_timeline / attendance)
        if ($this->db->table_exists('user_timeline')) {
            $rankings['top_consistency'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code,
                        COUNT(DISTINCT DATE(t.last_update)) AS metric_val, COUNT(*) AS raw_cnt
                 FROM user_timeline t
                 INNER JOIN user_web u ON u.userID = t.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND t.last_update BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, raw_cnt DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code,
                        COUNT(DISTINCT DATE(t.last_update)) AS metric_val, COUNT(*) AS raw_cnt
                 FROM user_timeline t
                 INNER JOIN user_web u ON u.userID = t.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND t.last_update <= ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, raw_cnt DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'hari aktif',
                $monthLabel
            );
        } else {
            $rankings['top_consistency'] = $rankings['top_discipline'];
        }

        // 7. Top Collaborate (Team support via referrals)
        if ($this->db->table_exists('referrals')) {
            $rankings['top_collaborate'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(r.referralID) AS metric_val
                 FROM referrals r
                 INNER JOIN user_web u ON u.userID = r.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND r.last_update BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(r.referralID) AS metric_val
                 FROM referrals r
                 INNER JOIN user_web u ON u.userID = r.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND (r.last_update IS NULL OR r.last_update <= ?)
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'kolaborasi',
                $monthLabel
            );
        } else {
            $rankings['top_collaborate'] = array();
        }

        // 8. Top Leader (Development: unit leaders ranked by combined team Weighted APE)
        if ($curProdId > 0) {
            $q = $this->db->query(
                "SELECT
                    COALESCE(
                        (SELECT a2.agent_name FROM dim_agent a2 WHERE a2.agent_code = d.unit_code LIMIT 1),
                        (SELECT u2.employee_name FROM user_web u2 WHERE u2.agent_code = d.unit_code AND u2.employee_name <> '' LIMIT 1)
                    ) AS display_name,
                    d.unit_code AS agent_code,
                    (
                        SELECT u3.Photo FROM user_web u3
                        WHERE u3.agent_code = d.unit_code AND u3.Photo IS NOT NULL AND u3.Photo <> ''
                        ORDER BY u3.userID ASC LIMIT 1
                    ) AS photo_file,
                    SUM(f.weighted_ape) AS metric_val
                 FROM fact_agent_production f
                 INNER JOIN dim_agent d ON d.agent_id = f.agent_id
                 WHERE f.period_id = ? AND d.unit_code IS NOT NULL AND d.unit_code <> ''
                 GROUP BY d.unit_code
                 HAVING display_name IS NOT NULL AND TRIM(display_name) <> '' AND metric_val > 0
                 ORDER BY metric_val DESC
                 LIMIT 3",
                array($curProdId)
            );
            $rankings['top_leader'] = $this->format_entries($q ? $q->result() : array(), 'ape', $prodScopeLabel);
        } else {
            $rankings['top_leader'] = array();
        }

        // 9. Top Momentum (Improvement: highest Weighted Case count in production period)
        if ($curProdId > 0) {
            $q = $this->db->query(
                "SELECT d.agent_name AS display_name, d.agent_code, {$photoSubqueryByAgent} AS photo_file,
                        f.weighted_case AS metric_val
                 FROM fact_agent_production f
                 INNER JOIN dim_agent d ON d.agent_id = f.agent_id
                 WHERE f.period_id = ? AND f.weighted_case > 0
                 ORDER BY f.weighted_case DESC, f.weighted_ape DESC, d.agent_name ASC
                 LIMIT 3",
                array($curProdId)
            );
            $rankings['top_momentum'] = $this->format_entries($q ? $q->result() : array(), 'case', $prodScopeLabel);
        } else {
            $rankings['top_momentum'] = array();
        }

        // 10. Top Servant (Client Core: Financial Check + Policy Review consultations)
        if ($this->db->table_exists('checkfin_answer')) {
            $rankings['top_servant'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(c.answerID) AS metric_val
                 FROM checkfin_answer c
                 INNER JOIN user_web u ON u.userID = c.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND c.last_update BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(c.answerID) AS metric_val
                 FROM checkfin_answer c
                 INNER JOIN user_web u ON u.userID = c.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND (c.last_update IS NULL OR c.last_update <= ?)
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'layanan',
                $monthLabel
            );
        } else {
            $rankings['top_servant'] = array();
        }

        // 11. Top Innovation (Idea & Initiative: Connect AI chats + Try Me sessions)
        if ($this->db->table_exists('chats')) {
            $rankings['top_innovation'] = $this->query_monthly_or_cumulative(
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(ch.chatID) AS metric_val
                 FROM chats ch
                 INNER JOIN user_web u ON u.userID = ch.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND ch.last_update BETWEEN ? AND ?
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymStart, $ymEnd),
                "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, COUNT(ch.chatID) AS metric_val
                 FROM chats ch
                 INNER JOIN user_web u ON u.userID = ch.userID
                 WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
                   AND (ch.last_update IS NULL OR ch.last_update <= ?)
                 GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
                 HAVING metric_val > 0
                 ORDER BY metric_val DESC, u.userID ASC
                 LIMIT 3",
                array($ymEnd),
                'sesi',
                $monthLabel
            );
        } else {
            $rankings['top_innovation'] = array();
        }

        // 12. Top Influencer (Community Impact: monthly poin_hists or cumulative active XP)
        $rankings['top_influencer'] = $this->query_monthly_or_cumulative(
            "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code, SUM(ph.poin) AS metric_val
             FROM poin_hists ph
             INNER JOIN user_web u ON u.userID = ph.userID
             WHERE u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
               AND ph.poin > 0 AND ph.last_update BETWEEN ? AND ?
             GROUP BY u.userID, u.employee_name, u.Photo, u.agent_code
             HAVING metric_val > 0
             ORDER BY metric_val DESC, u.userID ASC
             LIMIT 3",
            array($ymStart, $ymEnd),
            "SELECT u.employee_name AS display_name, u.Photo AS photo_file, u.agent_code,
                    (GREATEST(COALESCE(u.poin, 0), COALESCE(u.tmp_poin, 0)) + COALESCE(u.poin_master, 0)) AS metric_val
             FROM user_web u
             WHERE u.Position IN ('Advisor', 'Partner') AND u.active = 1
               AND u.employee_name IS NOT NULL AND TRIM(u.employee_name) <> ''
             HAVING metric_val > 0
             ORDER BY metric_val DESC, u.userID ASC
             LIMIT 3",
            array(),
            'XP',
            $monthLabel
        );

        $categories = array();
        foreach (cc_coma_category_definitions() as $def) {
            $key = $def['key'];
            $topList = isset($rankings[$key]) ? $rankings[$key] : array();
            $winner = !empty($topList) ? $topList[0] : null;
            $categories[] = array(
                'key'         => $key,
                'title'       => $def['title'],
                'subtitle'    => $def['subtitle'],
                'icon'        => $def['icon'],
                'description' => $def['description'],
                'unit'        => $def['unit'],
                'winner'      => $winner,
                'top3'        => $topList,
            );
        }

        return array(
            'selected_period' => $selected,
            'periods'         => $periods,
            'prev_period'     => $prevPeriod,
            'next_period'     => $nextPeriod,
            'date_label'      => $selected['date_label'],
            'month_label'     => $monthLabel,
            'prod_scope'      => $prodScopeLabel,
            'categories'      => $categories,
        );
    }
}
