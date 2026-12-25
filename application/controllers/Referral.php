<?php
require_once 'Custom_CI_Controller.php';

class Referral extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("Referral_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["poins"] = $this->Referral_model->get_referral_lists($userID);
        $this->load->view("Referral_view", $data);
    }
}