<?php
require_once 'Custom_CI_Controller.php';

class Globals extends CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function checkfin()
    {
    	$this->load->model("User_model");
        $this->load->model("Link_model");
        $this->load->model("Referral_model");

        $token = $this->uri->segment(3);
    	$userID = $this->session->userdata("userID");

        // echo $token;
        $link = $this->Link_model->get_referral_link($token);

        if ($link != null) {
            if ($userID != "") {
                if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
                    $dataToInsert = array("userID" => $link->userID,
                                          "refer_userID" => $userID,
                                          "referral_type" => $link->ref_type,
                                          "referral_code" => $token,
                                          "last_update" => date("Y-m-d H:i:s"));
                    $this->Referral_model->add($dataToInsert);
                }
                redirect(site_url("Checkfin"));
            } else {
                if ($link->ref_type == 'checkfin') {
                    redirect(site_url("Globals/marketresreview?type=".$link->ref_type."&ref=".$token));
                } else if ($link->ref_type == 'policyrvw') {
                    redirect(site_url("Globals/polisreview?type=".$link->ref_type."&ref=".$token));
                }
            }
        } else {
            show_404();
        }
    }

    public function reviewpolicy()
    {
        $this->load->model("User_model");
        $this->load->model("Link_model");
        $this->load->model("Referral_model");

        $token = $this->uri->segment(3);
        $userID = $this->session->userdata("userID");

        // echo $token;
        $link = $this->Link_model->get_referral_link($token);

        if ($link != null) {
            if ($userID != "") {
                if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
                    $dataToInsert = array("userID" => $link->userID,
                                          "refer_userID" => $userID,
                                          "referral_type" => $link->ref_type,
                                          "referral_code" => $token,
                                          "last_update" => date("Y-m-d H:i:s"));
                    $this->Referral_model->add($dataToInsert);
                }
                redirect(site_url("Checkfin"));
            } else {
                if ($link->ref_type == 'checkfin') {
                    redirect(site_url("Globals/marketresreview?type=".$link->ref_type."&ref=".$token));
                } else if ($link->ref_type == 'policyrvw') {
                    redirect(site_url("Globals/polisreview?type=".$link->ref_type."&ref=".$token));
                }
            }
        } else {
            show_404();
        }
    }

    public function view_result()
    {   
        $this->load->model("User_model");
        $this->load->model("Checkfin_model");
        $this->load->library("qrgen");

        // Get Parameter
        $id = $this->input->get("id");

        // Get Data
        $data = array();
        $data["checkfins"] = $this->Checkfin_model->get_one_checkfin_requests($id);
        $data["users"] = $this->User_model->get_one_user_by_id($data["checkfins"]->userID);
        $ref_code = base64_encode($id);
        $data['referral_code'] = rawurlencode($ref_code);
        $data['linkUrl'] = $this->config->item("resultfin_url").$ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Checkfinresult_view2",$data);
    }

    public function result_fin()
    {   
        $this->load->model("User_model");
        $this->load->model("Checkfin_model");
        $this->load->library("qrgen");

        // Get Parameter
        $id = base64_decode(rawurldecode($this->input->get("ref")));

        // Get Data
        $data = array();
        $data["checkfins"] = $this->Checkfin_model->get_one_checkfin_requests($id);
        $data["users"] = $this->User_model->get_one_user_by_id($data["checkfins"]->userID);
        $ref_code = base64_encode($id);
        $data['referral_code'] = rawurlencode($ref_code);
        $data['linkUrl'] = $this->config->item("resultfin_url").$ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Checkfinresult_view2",$data);
    }

    public function view_review()
    {   
        $this->load->model("Polis_model");
        $this->load->library("qrgen");

        // Get Parameter
        $id = $this->input->get("id");

        $data = array();
        $data["answer"] = $this->Polis_model->get_one_polis_answers_by_id($id);
        $ref_code = base64_encode($id);
        $data['referral_code'] = rawurlencode($ref_code);
        $data['linkUrl'] = $this->config->item("resultrvw_url").$ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Polisresult_view2", $data);
    }

    public function result_rvw()
    {   
        $this->load->model("Polis_model");
        $this->load->library("qrgen");

        // Get Parameter
        $id = base64_decode(rawurldecode($this->input->get("ref")));

        $data = array();
        $data["answer"] = $this->Polis_model->get_one_polis_answers_by_id($id);
        $ref_code = base64_encode($id);
        $data['referral_code'] = rawurlencode($ref_code);
        $data['linkUrl'] = $this->config->item("resultrvw_url").$ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Polisresult_view2", $data);
    }

    public function polisreview() {

        // Get Parameter
        $token = $this->input->get("ref");
        $type = $this->input->get("type");
        
        $data = array("token" => $token, "type" => $type);
        $this->load->view("Polis_review_view", $data);
    }

    public function marketresreview() {

        // Get Parameter
        $token = $this->input->get("ref");
        $type = $this->input->get("type");
        
        $data = array("token" => $token, "type" => $type);
        $this->load->view("Market_checkfin_view", $data);
    }
}