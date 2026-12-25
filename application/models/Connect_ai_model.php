<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Connect_ai_model extends CI_Model {

    public function get_user($userID) {
        return $this->db
            ->where('userID', (int)$userID)
            ->limit(1)
            ->get('user_web')
            ->row_array();
    }

    private function normalize_position($position) {
        return strtolower(trim((string)$position));
    }

    private function latest_report_date_for_agent($agentCode) {
        if (!$agentCode) return NULL;

        $row = $this->db
            ->select_max('as_of_date', 'dt')
            ->where('agent_code', $agentCode)
            ->get('prod_agent_report')
            ->row_array();

        return !empty($row['dt']) ? $row['dt'] : NULL;
    }

    /**
     * Dashboard Connect AI adalah PERSONAL DASHBOARD untuk Advisor / Senior Advisor.
     * Scope tidak pernah berasal dari GET/POST advisorID atau userID.
     * Scope selalu berasal dari session userID -> user_web.userID.
     * Senior Advisor TIDAK otomatis mendapat akses ke advisor lain.
     */
    public function get_advisor_context($sessionUserID) {
        $advisor = $this->get_user($sessionUserID);
        if (!$advisor) return NULL;

        $position = $this->normalize_position(isset($advisor['Position']) ? $advisor['Position'] : '');
        $allowedPositions = array('advisor', 'senior advisor');

        if (!in_array($position, $allowedPositions, TRUE)) {
            return array(
                'forbidden' => TRUE,
                'message' => 'Connect AI hanya dapat dibuka oleh Advisor atau Senior Advisor.'
            );
        }

        $advisorID = (int)$advisor['userID'];
        $agentCode = !empty($advisor['agent_code']) ? trim($advisor['agent_code']) : '';
        if ($agentCode === '' && !empty($advisor['kode_agent'])) {
            $agentCode = trim($advisor['kode_agent']);
        }

        $assigned = $this->get_assigned_people($advisorID, 200);
        $counts = $this->get_pipeline_counts($advisorID);
        $activity = $this->get_advisor_activity($advisorID);
        $production = $this->get_advisor_production($agentCode);
        $priorities = $this->get_priority_prospects($advisorID, 100);

        $denominator = (int)$counts['pipeline'] + (int)$counts['closing'];
        $conversion = $denominator > 0
            ? (int)round(((int)$counts['closing'] / $denominator) * 100)
            : 0;

        $calcDelta = function($curr, $prev) {
            if ((int)$prev <= 0) return NULL;
            return (int)round((((int)$curr - (int)$prev) / (int)$prev) * 100);
        };

        $cur7Denom = (int)$counts['pipeline_7d'] + (int)$counts['closing_7d'];
        $prev7Denom = (int)$counts['pipeline_prev_7d'] + (int)$counts['closing_prev_7d'];
        $cur7Conv = $cur7Denom > 0 ? round(((int)$counts['closing_7d'] / $cur7Denom) * 100) : 0;
        $prev7Conv = $prev7Denom > 0 ? round(((int)$counts['closing_prev_7d'] / $prev7Denom) * 100) : 0;

        $counts['active_delta_pct'] = $calcDelta($counts['active_7d'], $counts['active_prev_7d']);
        $counts['pipeline_delta_pct'] = $calcDelta($counts['pipeline_7d'], $counts['pipeline_prev_7d']);
        $counts['closing_delta_pct'] = $calcDelta($counts['closing_7d'], $counts['closing_prev_7d']);
        $counts['conversion_delta_pct'] = ($prev7Denom > 0 && $prev7Conv > 0)
            ? (int)round((($cur7Conv - $prev7Conv) / $prev7Conv) * 100)
            : NULL;

        return array(
            'authenticated_user' => array(
                'userID' => $advisorID,
                'name' => isset($advisor['employee_name']) ? $advisor['employee_name'] : '',
                'position' => isset($advisor['Position']) ? $advisor['Position'] : '',
                'position_normalized' => $position,
                'agent_code' => $agentCode,
                'unit_code' => isset($advisor['unit_code']) ? $advisor['unit_code'] : NULL,
                'region' => isset($advisor['region']) ? $advisor['region'] : NULL
            ),
            'scope' => array(
                'type' => 'personal',
                'role' => $position,
                'advisorID' => $advisorID,
                'rule' => 'Advisor dan Senior Advisor menggunakan PERSONAL SCOPE. Semua prospect/client/nasabah harus memiliki user_web.advisorID = authenticated_user.userID. Production hanya memakai authenticated_user.agent_code. Attendance/progress hanya memakai authenticated_user.userID. Senior Advisor tidak otomatis boleh melihat advisor lain.'
            ),
            'kpi' => array(
                'team_active' => $counts['active_assigned'],
                'pipeline' => $counts['pipeline'],
                'closing' => $counts['closing'],
                'team_health' => $conversion,
                'active_7d' => $counts['active_7d'],
                'pipeline_7d' => $counts['pipeline_7d'],
                'closing_7d' => $counts['closing_7d'],
                'active_prev_7d' => $counts['active_prev_7d'],
                'pipeline_prev_7d' => $counts['pipeline_prev_7d'],
                'closing_prev_7d' => $counts['closing_prev_7d'],
                'active_delta_pct' => $counts['active_delta_pct'],
                'pipeline_delta_pct' => $counts['pipeline_delta_pct'],
                'closing_delta_pct' => $counts['closing_delta_pct'],
                'conversion_delta_pct' => $counts['conversion_delta_pct'],
                'mtd_weighted_case' => $production['mtd_weighted_case'],
                'mtd_weighted_ape' => $production['mtd_weighted_ape'],
                'ytd_weighted_case' => $production['ytd_weighted_case'],
                'ytd_weighted_ape' => $production['ytd_weighted_ape'],
                'production_as_of_date' => $production['as_of_date']
            ),
            'activity' => $activity,
            'pipeline_breakdown' => $counts,
            'priority_candidates' => $priorities,
            'priority_total' => count($priorities),
            'assigned_sample' => $assigned,
            'definitions' => array(
                'team_active' => 'Jumlah data aktif yang assigned ke authenticated Advisor/Senior Advisor melalui user_web.advisorID = authenticated_user.userID.',
                'pipeline' => 'Jumlah assigned user dengan Position = Prospect.',
                'closing' => 'Jumlah assigned user yang sudah menjadi Nasabah/Client atau memiliki nomor polis.',
                'team_health' => 'Ditampilkan sebagai conversion rate = closing / (pipeline + closing). ID field tetap team_health agar kompatibel dengan layout lama.',
                'production' => 'Production personal berdasarkan prod_agent_report.agent_code = agent_code authenticated user.',
                'attendance' => 'Aktivitas kehadiran personal berdasarkan attendance.userID = authenticated_user.userID.',
                'progress' => 'Aktivitas progress personal berdasarkan progress.userID = authenticated_user.userID.'
            )
        );
    }

    private function get_pipeline_counts($advisorID) {
        $base = array(
            'active_assigned' => 0,
            'pipeline' => 0,
            'closing' => 0,
            'prospect' => 0,
            'client' => 0,
            'nasabah' => 0,
            'active_7d' => 0,
            'pipeline_7d' => 0,
            'closing_7d' => 0,
            'active_prev_7d' => 0,
            'pipeline_prev_7d' => 0,
            'closing_prev_7d' => 0
        );

        $d7 = $this->db->escape(date('Y-m-d H:i:s', strtotime('-7 days')));
        $d14 = $this->db->escape(date('Y-m-d H:i:s', strtotime('-14 days')));

        $rows = $this->db
            ->select("
                COUNT(*) AS total_assigned,
                SUM(CASE WHEN COALESCE(active,1)=1 THEN 1 ELSE 0 END) AS active_assigned,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='prospect' THEN 1 ELSE 0 END) AS prospect,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='client' THEN 1 ELSE 0 END) AS client,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='nasabah' THEN 1 ELSE 0 END) AS nasabah,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='prospect' THEN 1 ELSE 0 END) AS pipeline,
                SUM(CASE WHEN LOWER(COALESCE(Position,'')) IN ('client','nasabah') OR (nopolis IS NOT NULL AND TRIM(nopolis) <> '') THEN 1 ELSE 0 END) AS closing,
                SUM(CASE WHEN COALESCE(active,1)=1 AND last_update >= {$d7} THEN 1 ELSE 0 END) AS active_7d,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='prospect' AND last_update >= {$d7} THEN 1 ELSE 0 END) AS pipeline_7d,
                SUM(CASE WHEN (LOWER(COALESCE(Position,'')) IN ('client','nasabah') OR (nopolis IS NOT NULL AND TRIM(nopolis) <> '')) AND last_update >= {$d7} THEN 1 ELSE 0 END) AS closing_7d,
                SUM(CASE WHEN COALESCE(active,1)=1 AND last_update >= {$d14} AND last_update < {$d7} THEN 1 ELSE 0 END) AS active_prev_7d,
                SUM(CASE WHEN LOWER(COALESCE(Position,''))='prospect' AND last_update >= {$d14} AND last_update < {$d7} THEN 1 ELSE 0 END) AS pipeline_prev_7d,
                SUM(CASE WHEN (LOWER(COALESCE(Position,'')) IN ('client','nasabah') OR (nopolis IS NOT NULL AND TRIM(nopolis) <> '')) AND last_update >= {$d14} AND last_update < {$d7} THEN 1 ELSE 0 END) AS closing_prev_7d
            ", FALSE)
            ->from('user_web')
            ->where('advisorID', (int)$advisorID)
            ->get()
            ->row_array();

        if (!$rows) return $base;
        foreach ($base as $k => $v) {
            if (isset($rows[$k])) $base[$k] = (int)$rows[$k];
        }
        $base['total_assigned'] = isset($rows['total_assigned']) ? (int)$rows['total_assigned'] : 0;
        return $base;
    }

    private function get_assigned_people($advisorID, $limit = 200) {
        return $this->db
            ->select('userID, employee_name, Position, region, status, stats, last_update, datefrom, dateto, nopolis', FALSE)
            ->from('user_web')
            ->where('advisorID', (int)$advisorID)
            ->order_by('last_update', 'DESC')
            ->limit((int)$limit)
            ->get()
            ->result_array();
    }

    private function get_advisor_activity($advisorID) {
        $now = date('Y-m-d H:i:s');
        $d7 = date('Y-m-d H:i:s', strtotime('-7 days'));
        $d30 = date('Y-m-d H:i:s', strtotime('-30 days'));

        $att7 = (int)$this->db
            ->where('userID', (int)$advisorID)
            ->where('attendanceDt >=', $d7)
            ->where('attendanceDt <=', $now)
            ->count_all_results('attendance');

        $prog7 = (int)$this->db
            ->where('userID', (int)$advisorID)
            ->where('progressDt >=', $d7)
            ->where('progressDt <=', $now)
            ->count_all_results('progress');

        $att30 = (int)$this->db
            ->where('userID', (int)$advisorID)
            ->where('attendanceDt >=', $d30)
            ->where('attendanceDt <=', $now)
            ->count_all_results('attendance');

        $prog30 = (int)$this->db
            ->where('userID', (int)$advisorID)
            ->where('progressDt >=', $d30)
            ->where('progressDt <=', $now)
            ->count_all_results('progress');

        $lastAttendance = $this->db
            ->select_max('attendanceDt', 'dt')
            ->where('userID', (int)$advisorID)
            ->get('attendance')
            ->row_array();

        $lastProgress = $this->db
            ->select_max('progressDt', 'dt')
            ->where('userID', (int)$advisorID)
            ->get('progress')
            ->row_array();

        return array(
            'attendance_7d' => $att7,
            'progress_7d' => $prog7,
            'attendance_30d' => $att30,
            'progress_30d' => $prog30,
            'last_attendance' => !empty($lastAttendance['dt']) ? $lastAttendance['dt'] : NULL,
            'last_progress' => !empty($lastProgress['dt']) ? $lastProgress['dt'] : NULL
        );
    }

    private function get_advisor_production($agentCode) {
        $out = array(
            'as_of_date' => NULL,
            'mtd_weighted_case' => 0,
            'mtd_weighted_ape' => 0,
            'ytd_weighted_case' => 0,
            'ytd_weighted_ape' => 0
        );
        if (!$agentCode) return $out;

        $latest = $this->latest_report_date_for_agent($agentCode);
        if (!$latest) return $out;

        $row = $this->db
            ->select('as_of_date, COALESCE(SUM(mtd_weighted_case),0) mtd_weighted_case, COALESCE(SUM(mtd_weighted_ape),0) mtd_weighted_ape, COALESCE(SUM(ytd_weighted_case),0) ytd_weighted_case, COALESCE(SUM(ytd_weighted_ape),0) ytd_weighted_ape', FALSE)
            ->from('prod_agent_report')
            ->where('agent_code', $agentCode)
            ->where('as_of_date', $latest)
            ->group_by('as_of_date')
            ->get()
            ->row_array();

        if ($row) {
            $out['as_of_date'] = $row['as_of_date'];
            $out['mtd_weighted_case'] = (float)$row['mtd_weighted_case'];
            $out['mtd_weighted_ape'] = (float)$row['mtd_weighted_ape'];
            $out['ytd_weighted_case'] = (float)$row['ytd_weighted_case'];
            $out['ytd_weighted_ape'] = (float)$row['ytd_weighted_ape'];
        }
        return $out;
    }

    private function get_priority_prospects($advisorID, $limit = 100) {
        $rows = $this->db
            ->select('userID, employee_name, Position, region, status, stats, last_update, datefrom, dateto, nopolis', FALSE)
            ->from('user_web')
            ->where('advisorID', (int)$advisorID)
            ->where("LOWER(COALESCE(Position,'')) = 'prospect'", NULL, FALSE)
            ->where("COALESCE(active,1) = 1", NULL, FALSE)
            ->order_by('last_update', 'ASC')
            ->limit(100)
            ->get()
            ->result_array();

        $out = array();
        $today = strtotime(date('Y-m-d'));

        foreach ($rows as $r) {
            $lastTs = !empty($r['last_update']) ? strtotime($r['last_update']) : 0;
            $daysIdle = $lastTs ? max(0, (int)floor(($today - $lastTs) / 86400)) : 999;

            $endTs = !empty($r['dateto']) ? strtotime($r['dateto']) : 0;
            $daysToEnd = $endTs ? (int)ceil(($endTs - $today) / 86400) : NULL;

            $score = 0;
            $reasons = array();

            if ($daysIdle >= 14) {
                $score += 45;
                $reasons[] = 'belum di-update selama '.$daysIdle.' hari';
            } elseif ($daysIdle >= 7) {
                $score += 30;
                $reasons[] = 'belum di-update selama '.$daysIdle.' hari';
            } elseif ($daysIdle >= 3) {
                $score += 15;
                $reasons[] = 'follow-up terakhir '.$daysIdle.' hari lalu';
            }

            if ($daysToEnd !== NULL && $daysToEnd <= 3 && $daysToEnd >= 0) {
                $score += 35;
                $reasons[] = 'target follow-up mendekati batas tanggal';
            } elseif ($daysToEnd !== NULL && $daysToEnd < 0) {
                $score += 40;
                $reasons[] = 'target follow-up sudah melewati tanggal';
            }

            if (empty($r['status'])) {
                $score += 10;
                $reasons[] = 'status prospect belum terisi';
            }

            if ($score <= 0) {
                $score = 5;
                $reasons[] = 'prospect aktif untuk dipantau';
            }

            $out[] = array(
                'userID' => (int)$r['userID'],
                'name' => $r['employee_name'],
                'area' => $r['region'],
                'position' => $r['Position'],
                'status' => $r['status'],
                'stats' => $r['stats'],
                'last_update' => $r['last_update'],
                'days_idle' => $daysIdle,
                'days_to_end' => $daysToEnd,
                'score' => $score,
                'reason' => implode('; ', $reasons)
            );
        }

        usort($out, function($a, $b) {
            if ($a['score'] === $b['score']) {
                return $b['days_idle'] <=> $a['days_idle'];
            }
            return $b['score'] <=> $a['score'];
        });

        return array_slice($out, 0, (int)$limit);
    }

    public function get_cached_insight($userID, $scopeKey) {
        if (!$this->db->table_exists('ai_insight_cache')) return NULL;
        return $this->db
            ->where('userID', (int)$userID)
            ->where('scope_key', $scopeKey)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->order_by('cacheID', 'DESC')
            ->limit(1)
            ->get('ai_insight_cache')
            ->row_array();
    }

    public function save_insight($userID, $scopeKey, $payload, $ai, $minutes = 15) {
        if (!$this->db->table_exists('ai_insight_cache')) return;
        $this->db->insert('ai_insight_cache', array(
            'userID' => (int)$userID,
            'scope_key' => $scopeKey,
            'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),
            'ai_json' => json_encode($ai, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES),
            'generated_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s', time() + (60 * (int)$minutes))
        ));
    }

    public function log_chat($userID, $sessionKey, $question, $response) {
        if (!$this->db->table_exists('ai_chat_log')) return;
        $this->db->insert('ai_chat_log', array(
            'userID' => (int)$userID,
            'session_key' => $sessionKey,
            'question' => $question,
            'response' => $response,
            'created_at' => date('Y-m-d H:i:s')
        ));
    }
}
