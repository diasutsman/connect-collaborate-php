<?php
require_once 'Custom_CI_Controller.php';

class Partnership extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("User_model");
        $this->load->model("Partnership_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $data["partnership"] = $this->Partnership_model->get_requests_by_userID($userID);
        $this->load->view("Partnership_view", $data);
    }

    public function submit_requests() {
        $this->load->model("User_model");
        $this->load->model("Partnership_model");

        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $advisor = $this->User_model->get_one_user_by_id($users->advisorID);
        $partnership = $this->Partnership_model->get_requests_by_userID($userID);
        if ($partnership != null) {
            $data = array("userID" => $userID,
                          "advisorID" => $users->advisorID,
                          "title" => "Permintaan partnership program oleh ".$users->employee_name,
                          "stats" => "N",
                          "last_update" => date("Y-m-d H:i:s"));
            $this->Partnership_model->update($partnership->requestID, $data);
        } else {
            $data = array("userID" => $userID,
                          "advisorID" => $users->advisorID,
                          "title" => "Permintaan partnership program oleh ".$users->employee_name,
                          "stats" => "P",
                          "last_update" => date("Y-m-d H:i:s"));
            $this->Partnership_model->add($data);
        }
        $this->insert_notif_to_advisor($users->employee_name." mengirimkan permintaan partnership program", $users->employee_name." mengirimkan permintaan partnership program kepada ".$advisor->employee_name, "#", $users->advisorID);

        echo 0;
    }
}