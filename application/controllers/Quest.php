<?php
require_once 'Custom_CI_Controller.php';

class Quest extends Custom_CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->load->model("User_model");
        $this->load->model("Quest_model");
        $this->load->model("Growthhub_model");
        $this->load->model("Notif_model");

        $userID = (int) $this->session->userdata("userID");
        $position = (string) ($this->session->userdata("position") ?? '');

        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["quest"] = $this->Quest_model->get_quest($position);
        $data["questdet"] = $this->Quest_model->get_quest_det2($userID, $position);
        $data["quest2"] = $this->Quest_model->get_quest_growth(1, $position);
        $data["questdet2"] = $this->Quest_model->get_quest_det2_growth($userID, 1, $position);
        $data["unread_notifs"] = (int) $this->Notif_model->get_count_notifs($userID, "0", "");

        $wb = $this->Growthhub_model->get_world_boss_data($userID);
        $habits = $this->Growthhub_model->get_habits($userID);

        $rawTab = strtolower(trim((string) ($this->input->get('tab') ?? '')));
        $rawSub = strtolower(trim((string) ($this->input->get('sub') ?? '')));
        $validSubtabs = array('daily', 'weekly', 'lifetime');

        if (in_array($rawTab, $validSubtabs, true)) {
            $activeTab = 'quest';
            $activeSubtab = $rawTab;
        } else {
            $activeTab = ($rawTab === 'quest') ? 'quest' : 'worldboss';
            $activeSubtab = in_array($rawSub, $validSubtabs, true) ? $rawSub : 'daily';
        }

        $data["boss_data"] = array(
            'season'           => (string) ($wb['season'] ?? ('SEASON ' . date('n'))),
            'boss_name'        => (string) ($wb['boss_name'] ?? 'THE FOG'),
            'boss_sub'         => (string) ($wb['boss_sub'] ?? 'World Boss'),
            'community_damage' => (int) ($wb['community_damage'] ?? 0),
            'community_target' => max(1, (int) ($wb['community_target'] ?? 25000)),
            'community_pct'    => max(0, min(100, (int) ($wb['community_pct'] ?? 0))),
            'top_contributors' => (isset($wb['top_contributors']) && is_array($wb['top_contributors'])) ? $wb['top_contributors'] : array(),
            'user_damage'      => (int) ($wb['user_damage'] ?? 0),
            'user_rank'        => (isset($wb['user_rank']) && $wb['user_rank'] !== null) ? (int) $wb['user_rank'] : null,
            'habits'           => is_array($habits) ? $habits : array('core' => array(), 'custom' => array()),
            'weekly_stats'     => (isset($wb['stats']) && is_array($wb['stats'])) ? $wb['stats'] : array(
                'say_hi'       => 0,
                'conversation' => 0,
                'learning'     => 0,
                'prospecting'  => 0,
                'reflection'   => 0,
            ),
            'all_time_counts'  => (isset($wb['all_time_counts']) && is_array($wb['all_time_counts'])) ? $wb['all_time_counts'] : array(
                'outreach'         => 0,
                'conversation'     => 0,
                'learning'         => 0,
                'business_builder' => 0,
                'reflection'       => 0,
            ),
            'weekly_quests'    => (isset($wb['weekly_quests']) && is_array($wb['weekly_quests'])) ? $wb['weekly_quests'] : array(),
            'lifetime_quests'  => (isset($wb['lifetime_quests']) && is_array($wb['lifetime_quests'])) ? $wb['lifetime_quests'] : array(),
            'active_tab'       => $activeTab,
            'active_subtab'    => $activeSubtab,
        );

        $this->load->view("Quest_view", $data);
    }

    public function milestone()
    {
        $this->load->model("User_model");
        $this->load->model("Quest_model");
        $this->load->model("Notif_model");

        $userID = (int) $this->session->userdata("userID");
        $position = (string) ($this->session->userdata("position") ?? '');

        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["quest"] = $this->Quest_model->get_quest($position);
        $data["questdet"] = $this->Quest_model->get_quest_det2($userID, $position);
        $data["quest2"] = $this->Quest_model->get_quest_growth(1, $position);
        $data["questdet2"] = $this->Quest_model->get_quest_det2_growth($userID, 1, $position);
        $data["unread_notifs"] = (int) $this->Notif_model->get_count_notifs($userID, "0", "");

        $rawTab = strtolower(trim((string) ($this->input->get('tab') ?? 'milestone')));
        $data["active_tab"] = ($rawTab === 'growth' || $rawTab === 'project') ? 'growth' : 'milestone';

        $this->load->view("Milestone_view", $data);
    }

    public function detail()
    {
        $this->load->model("User_model");
        $this->load->model("Quest_model");

        $id = $this->input->get("id");
        $userID = (int) $this->session->userdata("userID");

        $data = array();
        $data["questdet"] = $this->Quest_model->get_quest_by_id($id, $userID);

        $this->load->view("Quest_detail_view", $data);
    }

    public function redeem()
    {
        $this->load->model("Redeem_model");
        $this->load->model("Quest_model");
        $this->load->model("User_model");
        $this->load->model("Poin_model");
        $this->load->model("Attendance_model");

        $userID = (int) $this->session->userdata("userID");
        $idQuestdet = $this->input->post("quest");
        $quest = $this->Quest_model->get_one_quest($idQuestdet);
        if (!$quest) {
            echo 0;
            return;
        }

        $gainedMP = (int) ($quest->gainedMP ?? 0);
        $titleDet = (string) ($quest->titledet ?? '');
        $repeatable = (int) ($quest->repeatable ?? 0);

        $dataToInsert = array(
            "userID"      => $userID,
            "idQuestdet"  => $idQuestdet,
            "stats"       => "A",
            "poin_master" => $gainedMP,
            "redeemDt"    => date("Y-m-d H:i:s")
        );
        $this->Redeem_model->add($dataToInsert);

        $dataTimeline = array(
            "userID"       => $userID,
            "activityText" => (string) $this->session->userdata("name") . " had completed mission <b>" . $titleDet . "<b>",
            "last_update"  => date("Y-m-d H:i:s")
        );
        $this->User_model->add_timeline($dataTimeline);

        if ($gainedMP > 0) {
            $dataHist = array(
                "refer_userID" => $userID,
                "judul"        => "Get master point from competing mission " . $titleDet,
                "ref_type"     => 'scanpoints',
                "poin"         => $gainedMP,
                "userID"       => $userID,
                "stats"        => "A",
                "last_update"  => date("Y-m-d H:i:s")
            );
            $this->Poin_model->add($dataHist);

            $admin = $this->User_model->get_one_user_by_id($userID);
            if ($admin) {
                $dataPoint = array("poin_master" => (int) ($admin->poin_master ?? 0) + $gainedMP);
                $this->User_model->update($dataPoint, $userID);
            }
        }

        if ($repeatable === 1) {
            $this->Attendance_model->reset_attendance($idQuestdet, $userID);
        }

        echo 0;
    }
}
