<?php
require_once 'Custom_CI_Controller.php';

class Leaderboard extends Custom_CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->helper('cc_ui_icons');
    }

    public function index()
    {
        $this->load->model("User_model");
        $this->load->model("Growthhub_model");

        $userID = (int) $this->session->userdata("userID");
        $period = (string) ($this->input->get("period") ?: "month");
        $tab = (string) ($this->input->get("tab") ?: "ranking");
        $metric = (string) ($this->input->get("metric") ?: "konsisten");

        $data = array();
        $data["leaderboard_points"] = $this->User_model->get_leaderboard_points("Partner") ?: array();
        $data["leaderboard_clients"] = $this->User_model->get_leaderboard_clients("Partner") ?: array();
        $data["leaderboard_klaim"] = $this->User_model->get_leaderboard_klaim("Partner") ?: array();
        $data["leaderboard_api"] = $this->User_model->get_leaderboard_api() ?: array();
        $data["leaderboard_polis"] = $this->User_model->get_leaderboard_polis() ?: array();
        $data["leaderboard_partners"] = $this->User_model->get_leaderboard_partners() ?: array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["profile"] = $this->Growthhub_model->get_user_profile($userID);
        $data["tab"] = $tab;
        $data["period"] = $period;
        $data["metric"] = $metric;
        $data["connectors"] = $this->Growthhub_model->get_leaderboard_connectors($period, $metric, 20);
        $data["medals"] = $this->Growthhub_model->get_user_medals($userID);
        $data["master_jobs"] = $this->Growthhub_model->get_active_master_jobs();
        $data["route_base"] = "leaderboard";

        $this->load->view("Leaderboard_view", $data);
    }
}
