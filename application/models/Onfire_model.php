<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Onfire_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('cc_onfire');
    }

    public function get_active_momentum()
    {
        if (!$this->db->table_exists('momentum')) {
            return null;
        }
        $q = $this->db->query(
            "SELECT * FROM momentum WHERE active = 1 ORDER BY momentumID DESC LIMIT 1"
        );
        $row = $q ? $q->row() : null;
        if ($row) {
            return $row;
        }
        $q2 = $this->db->query("SELECT * FROM momentum ORDER BY momentumID DESC LIMIT 1");
        return $q2 ? $q2->row() : null;
    }

    public function get_available_periods()
    {
        if (!$this->db->table_exists('dim_time_period') || !$this->db->table_exists('fact_agent_production')) {
            return array();
        }
        $sql = "SELECT p.period_id, p.year, p.month, p.as_of_date, p.period_type, COUNT(f.fact_id) AS row_count
                FROM dim_time_period p
                INNER JOIN fact_agent_production f ON f.period_id = p.period_id
                GROUP BY p.period_id, p.year, p.month, p.as_of_date, p.period_type
                HAVING COUNT(f.fact_id) > 0
                ORDER BY p.as_of_date DESC,
                         CASE WHEN p.period_type = 'YTD' THEN 0 ELSE 1 END ASC,
                         p.period_id DESC";
        $q = $this->db->query($sql);
        $rows = $q ? $q->result() : array();
        $out = array();
        foreach ($rows as $r) {
            $out[] = array(
                'period_id'   => (int) $r->period_id,
                'as_of_date'  => (string) $r->as_of_date,
                'date_label'  => cc_onfire_format_date_id($r->as_of_date),
                'period_type' => (string) $r->period_type,
                'row_count'   => (int) $r->row_count,
            );
        }
        return $out;
    }

    public function get_leaderboard($requestedPeriodId = 0, $limit = 100)
    {
        $momentum = $this->get_active_momentum();
        $periods = $this->get_available_periods();

        $selectedPeriod = null;
        $reqId = (int) $requestedPeriodId;
        if ($reqId > 0) {
            foreach ($periods as $p) {
                if ((int) $p['period_id'] === $reqId) {
                    $selectedPeriod = $p;
                    break;
                }
            }
        }
        if ($selectedPeriod === null && !empty($periods)) {
            $selectedPeriod = $periods[0];
        }

        $result = array(
            'momentum_name'    => $momentum && !empty($momentum->momentumNm) ? (string) $momentum->momentumNm : 'ON FIRE',
            'selected_period'  => $selectedPeriod,
            'periods'          => $periods,
            'date_label'       => $selectedPeriod ? $selectedPeriod['date_label'] : cc_onfire_format_date_id(date('Y-m-d')),
            'ape_target'       => 100000000.0,
            'total_agents'     => 0,
            'achieved_count'   => 0,
            'progress_count'   => 0,
            'zero_count'       => 0,
            'rows'             => array(),
            'has_more'         => false,
        );

        if ($selectedPeriod === null) {
            return $result;
        }

        $periodId = (int) $selectedPeriod['period_id'];

        $maxRow = $this->db->query(
            "SELECT MAX(weighted_ape) AS max_ape, COUNT(*) AS cnt FROM fact_agent_production WHERE period_id = ?",
            array($periodId)
        )->row();
        $maxObservedApe = $maxRow ? (float) $maxRow->max_ape : 0.0;
        $totalAgents = $maxRow ? (int) $maxRow->cnt : 0;

        $rawApeTarget = ($momentum && isset($momentum->jml_ape)) ? (float) $momentum->jml_ape : 100000.0;
        $apeTarget = cc_onfire_resolve_ape_target($rawApeTarget, $maxObservedApe);
        $caseTarget = ($momentum && isset($momentum->jml_case)) ? (int) $momentum->jml_case : 0;

        // Aggregate summary counts across full period without N+1 queries
        $statRow = $this->db->query(
            "SELECT
                SUM(CASE WHEN weighted_ape >= ? THEN 1 ELSE 0 END) AS achieved_cnt,
                SUM(CASE WHEN weighted_ape > 0 AND weighted_ape < ? THEN 1 ELSE 0 END) AS progress_cnt,
                SUM(CASE WHEN weighted_ape <= 0 THEN 1 ELSE 0 END) AS zero_cnt
             FROM fact_agent_production
             WHERE period_id = ?",
            array($apeTarget, $apeTarget, $periodId)
        )->row();

        $safeLimit = max(10, min(500, (int) $limit));
        $sql = "SELECT
                    f.agent_id,
                    d.agent_code,
                    d.agent_name,
                    d.community,
                    f.weighted_ape,
                    f.weighted_case,
                    (
                        SELECT u.Photo
                        FROM user_web u
                        WHERE u.agent_code <> '' AND u.agent_code = d.agent_code AND u.Photo IS NOT NULL AND u.Photo <> ''
                        ORDER BY u.userID ASC
                        LIMIT 1
                    ) AS photo_file
                FROM fact_agent_production f
                INNER JOIN dim_agent d ON d.agent_id = f.agent_id
                WHERE f.period_id = ?
                ORDER BY f.weighted_ape DESC, f.weighted_case DESC, d.agent_name ASC
                LIMIT ?";

        $q = $this->db->query($sql, array($periodId, $safeLimit));
        $dbRows = $q ? $q->result() : array();

        $rows = array();
        $rank = 1;
        foreach ($dbRows as $r) {
            $photoUrl = '';
            $pf = trim((string) ($r->photo_file ?? ''));
            if ($pf !== '' && is_file(FCPATH . 'uploads/profile/' . $pf)) {
                $photoUrl = base_url('uploads/profile/' . $pf);
            }
            $rows[] = cc_onfire_compute_row(
                $rank,
                (string) ($r->agent_name ?? ''),
                (float) ($r->weighted_ape ?? 0),
                (float) ($r->weighted_case ?? 0),
                $apeTarget,
                $caseTarget,
                $photoUrl,
                (string) ($r->agent_code ?? ''),
                (string) ($r->community ?? '')
            );
            $rank++;
        }

        $result['ape_target'] = $apeTarget;
        $result['total_agents'] = $totalAgents;
        $result['achieved_count'] = $statRow ? (int) $statRow->achieved_cnt : 0;
        $result['progress_count'] = $statRow ? (int) $statRow->progress_cnt : 0;
        $result['zero_count'] = $statRow ? (int) $statRow->zero_cnt : 0;
        $result['rows'] = $rows;
        $result['has_more'] = ($totalAgents > count($rows));

        return $result;
    }
}
