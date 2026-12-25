<?php
require_once 'Custom_CI_Controller.php';

class Growthhub extends Custom_CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Growthhub_model', 'gh');
        $this->load->helper('cc_ui_icons');
    }

    private function json_out($payload, $code = 200)
    {
        return $this->output
            ->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function job_catalog($jobLevel = 1)
    {
        if (!function_exists('cc_gh_hydrate_job_entry')) {
            $helperPath = APPPATH . 'helpers/cc_growthhub_catalog_helper.php';
            if (is_file($helperPath)) {
                require_once $helperPath;
            }
        }
        $masterJobs = $this->gh->get_master_jobs_map();
        $defs = array();
        foreach ($masterJobs as $k => $row) {
            $defs[$k] = cc_gh_hydrate_job_entry($row, $jobLevel);
        }
        return $defs;
    }

    private function pick_active_job_key(array $catalog, $preferredKey = '')
    {
        $pref = strtolower(trim((string) $preferredKey));
        if ($pref !== '' && isset($catalog[$pref])) {
            return $pref;
        }
        foreach ($catalog as $k => $item) {
            if ((int) ($item['is_active'] ?? 1) === 1) {
                return $k;
            }
        }
        foreach ($catalog as $k => $_) {
            return $k;
        }
        return '';
    }

    public function index()
    {
        $userID = (int) $this->session->userdata('userID');
        $data = array(
            'profile' => $this->gh->get_user_profile($userID),
            'habits'  => $this->gh->get_habits($userID),
        );
        $this->load->view('Growthhub_view', $data);
    }

    public function job()
    {
        $userID = (int) $this->session->userdata('userID');
        $profile = $this->gh->get_user_profile($userID);
        $catalog = $this->job_catalog((int) ($profile['job_level'] ?? 1));
        $activeKey = $this->pick_active_job_key($catalog, $profile['job_key'] ?? '');
        $data = array(
            'profile'    => $profile,
            'catalog'    => $catalog,
            'active_job' => $activeKey !== '' ? $catalog[$activeKey] : array(),
        );
        $this->load->view('Growthhub_job_view', $data);
    }

    public function evolution()
    {
        $userID = (int) $this->session->userdata('userID');
        $profile = $this->gh->get_user_profile($userID);
        $catalog = $this->job_catalog((int) ($profile['job_level'] ?? 1));
        $activeKey = $this->pick_active_job_key($catalog, $profile['job_key'] ?? '');
        $data = array(
            'profile'    => $profile,
            'active_job' => $activeKey !== '' ? $catalog[$activeKey] : array(),
            'evolution'  => $this->gh->get_evolution_progress($userID),
        );
        $this->load->view('Growthhub_evolution_view', $data);
    }

    public function townhall()
    {
        $userID = (int) $this->session->userdata('userID');
        $tab = (string) ($this->input->get('tab') ?: 'ranking');
        $period = (string) ($this->input->get('period') ?: 'month');
        $metric = (string) ($this->input->get('metric') ?: 'konsisten');
        $profile = $this->gh->get_user_profile($userID);
        $connectors = $this->gh->get_leaderboard_connectors($period, $metric, 20);
        $medals = $this->gh->get_user_medals($userID);
        $data = array(
            'profile'     => $profile,
            'tab'         => $tab,
            'period'      => $period,
            'metric'      => $metric,
            'connectors'  => $connectors,
            'medals'      => $medals,
            'master_jobs' => $this->gh->get_active_master_jobs(),
            'route_base'  => 'growthhub/townhall',
        );
        $this->load->view('Growthhub_townhall_view', $data);
    }

    public function stats()
    {
        $userID = (int) $this->session->userdata('userID');
        $tab = (string) ($this->input->get('tab') ?: 'overview');
        $monthYm = $this->input->get('month');
        $range = (string) ($this->input->get('range') ?: 'monthly');
        $histEndYm = $this->input->get('end');
        $trendMonths = ((int) $this->input->get('trend') === 6) ? 6 : 3;
        $data = array(
            'tab'          => $tab,
            'trend_months' => $trendMonths,
            'profile'      => $this->gh->get_user_profile($userID),
            'stats'        => $this->gh->get_activity_stats($userID, $monthYm, $range, $histEndYm, $trendMonths),
        );
        $this->load->view('Growthhub_stats_view', $data);
    }

    public function toggle_priority()
    {
        $userID = (int) $this->session->userdata('userID');
        $prioKey = (string) $this->input->post('prio_key');
        $done = $this->gh->toggle_daily_priority($userID, $prioKey);
        return $this->json_out(array(
            'ok'       => $done !== null,
            'done'     => (bool) $done,
            'prio_key' => $prioKey,
        ));
    }

    public function toggle_habit()
    {
        $userID = (int) $this->session->userdata('userID');
        $key = (string) $this->input->post('habit_key');
        $day = $this->input->post('day_idx');
        if ($day !== null && $day !== '') {
            $mask = $this->gh->toggle_custom_day($userID, $key, (int) $day);
            $prof = $this->gh->get_user_profile($userID);
            return $this->json_out(array(
                'ok'        => $mask !== null,
                'week_mask' => $mask,
                'profile'   => array(
                    'level'    => (int) $prof['level'],
                    'xp_cur'   => (int) $prof['xp_cur'],
                    'xp_max'   => (int) $prof['xp_max'],
                    'xp_pct'   => (int) $prof['xp_pct'],
                    'total_xp' => (int) $prof['total_xp'],
                ),
            ));
        }
        $rule = $this->gh->get_core_habit_rule($key);
        if (is_array($rule) && !empty($rule['is_auto'])) {
            $this->gh->sync_auto_core_habits($userID, array($rule['trigger_type']));
            $curProg = $this->gh->count_trigger_progress($userID, $rule['trigger_type']);
            $target = max(1, (int) ($rule['target_count'] ?? 1));
            $actionRel = (string) ($rule['action_url'] ?? '');
            $isCompleted = ($curProg >= $target);
            $autoMsg = $isCompleted
                ? Growthhub_model::build_auto_done_message($rule['trigger_type'], $target, (string) ($rule['title'] ?? ''))
                : 'Selesaikan aktivitas di fitur terkait untuk menandai tugas ini selesai.';
            return $this->json_out(array(
                'ok'              => false,
                'auto_validated'  => true,
                'trigger_type'    => (string) $rule['trigger_type'],
                'progress_cur'    => $curProg,
                'target_count'    => $target,
                'completed_today' => $isCompleted ? 1 : 0,
                'action_url'      => $actionRel !== '' ? base_url($actionRel) : '',
                'message'         => $autoMsg,
            ));
        }

        $next = $this->gh->toggle_core_habit($userID, $key);
        $prof = $this->gh->get_user_profile($userID);
        return $this->json_out(array(
            'ok'              => $next !== null,
            'completed_today' => $next,
            'profile'         => array(
                'level'    => (int) $prof['level'],
                'xp_cur'   => (int) $prof['xp_cur'],
                'xp_max'   => (int) $prof['xp_max'],
                'xp_pct'   => (int) $prof['xp_pct'],
                'total_xp' => (int) $prof['total_xp'],
            ),
        ));
    }

    public function add_habit()
    {
        $userID = (int) $this->session->userdata('userID');
        $title = (string) $this->input->post('title');
        $icon = (string) ($this->input->post('icon_key') ?: 'leaf');
        $ms = $this->gh->get_master_settings();
        $maxCustom = max(1, (int) ($ms['max_custom_habits'] ?? 10));
        $curCount = $this->gh->get_custom_habit_count($userID);
        if ($curCount >= $maxCustom) {
            return $this->json_out(array(
                'ok'    => false,
                'error' => 'Maksimal ' . $maxCustom . ' custom habit telah tercapai.',
            ), 200);
        }
        $row = $this->gh->add_custom_habit($userID, $title, $icon);
        return $this->json_out(array('ok' => $row !== null, 'habit' => $row));
    }

    public function select_job()
    {
        $userID = (int) $this->session->userdata('userID');
        $jobKey = strtolower(trim((string) $this->input->post('job_key')));
        $ok = $this->gh->set_job($userID, $jobKey);
        $profile = $this->gh->get_user_profile($userID);
        $catalog = $this->job_catalog((int) ($profile['job_level'] ?? 1));
        return $this->json_out(array(
            'ok'  => $ok,
            'job' => $ok && isset($catalog[$jobKey]) ? $catalog[$jobKey] : null,
        ));
    }
}
