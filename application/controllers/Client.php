<?php
require_once 'Custom_CI_Controller.php';

class Client extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("Requests_model");
    	$this->load->model("Hadiah_model");
        $this->load->model("User_model");

        $userID = $this->session->userdata("userID");
    	$data = array();
    	$data['hadiahs'] = $this->Hadiah_model->get_active_hadiah(); 
        $data['users'] = $this->User_model->get_one_user_by_id($userID);
    	$data['requests'] = $this->Requests_model->get_all_hadiah_requests($userID); 
        $data['clients'] = $this->User_model->get_user_by_postition_client();
        $this->load->view("Client_view", $data);
    }
}