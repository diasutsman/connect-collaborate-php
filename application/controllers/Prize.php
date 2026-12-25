<?php
require_once 'Custom_CI_Controller.php';

class Prize extends Custom_CI_Controller{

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
        $this->load->view("Prize_view", $data);
    }

    public function redeem()
    {
      $this->load->model("Requests_model");
      $this->load->model("Hadiah_model");
      $this->load->model("User_model");

      $userID = $this->session->userdata("userID");
      $data = array();
      $data['hadiahs'] = $this->Hadiah_model->get_active_hadiah(); 
      $data['users'] = $this->User_model->get_one_user_by_id($userID);
      $data['requests'] = $this->Requests_model->get_all_hadiah_requests($userID); 
      $this->load->view("Redeem_view", $data);
    }

    public function redeemlist()
    {
      $this->load->model("Requests_model");
      $this->load->model("Hadiah_model");
      $this->load->model("User_model");

      $userID = $this->session->userdata("userID");
      $data = array();
      $data['hadiahs'] = $this->Hadiah_model->get_active_hadiah(); 
      $data['users'] = $this->User_model->get_one_user_by_id($userID);
      $this->load->view("Redeem_view", $data);
    }

    public function tukarpoin() {
        $this->load->model("Requests_model");
        $this->load->model("Hadiah_model");
        $this->load->model("User_model");

        // Get Parameter
        $hadiahID = $this->input->post("hadiahID");
        $jml = $this->input->post("jml");
        $userID = $this->session->userdata("userID");

        $hadiah = $this->Hadiah_model->get_hadiah_by_id($hadiahID);
        $users = $this->User_model->get_one_user_by_id($userID);

        if ($users->tmp_poin > ($hadiah->req_poin * $jml)) {
            // Create Requests
            $dataRequests = array("requestTitle" => "Penukaran hadiah ".$hadiah->hadiahNm." x ".$jml,
                                  "userID" => $userID,
                                  "hadiahID" => $hadiahID,
                                  "hadiahNm" => $hadiah->hadiahNm,
                                  "req_poin" => $hadiah->req_poin,
                                  "hadiahImg" => $hadiah->hadiahImg,
                                  "qty" => $jml,
                                  "total_poin" => $hadiah->req_poin * $jml,
                                  "stats" => "P",
                                  "requestDt" => date("Y-m-d H:i:s"));
            $this->Requests_model->add($dataRequests);

            // Update Booked Poin
            $dataUpdate = array("tmp_poin" => $users->tmp_poin - ($hadiah->req_poin * $jml), "book_poin" => $users->book_poin + ($hadiah->req_poin * $jml));
            $this->User_model->update($dataUpdate, $userID);

            $this->insert_notif($users->employee_name." mengirimkan permintaan penukaran hadiah ".$jml." x ".$hadiah->hadiahNm, $users->employee_name." mengirimkan permintaan penukaran hadiah  ".$hadiah->hadiahNm." sebanyak ".$jml." pcs", "#", "Admin");

            // Insert History
            $histID = $this->insertHistory($this->session->userdata("userID"), "Redeem Hadiah", json_encode($dataRequests));

            echo "";
        } else {
            echo "Poin anda berjumlah ".$users->tmp_poin.", tidak mencukupi untuk melakukan penukaran hadiah !";
        }
    }
}