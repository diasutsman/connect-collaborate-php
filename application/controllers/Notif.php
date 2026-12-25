<?php
require_once 'Custom_CI_Controller.php';

class Notif extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("Notif_model");
    	$this->load->model("User_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["unread"] = $this->Notif_model->get_count_notifs($userID, 0, "");
        $data["read"] = $this->Notif_model->get_count_notifs($userID, 1, "");
        $data["notifs"] = $this->Notif_model->get_list_notifs($userID);
        $this->load->view("Notif_view", $data);
    }
}