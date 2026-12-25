<?php
require_once 'Custom_CI_Controller.php';

class Poin extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("Poin_model");
    	$this->load->model("User_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["poins"] = $this->Poin_model->get_poin_hists($userID);
        $this->load->view("Poin_view", $data);
    }
}