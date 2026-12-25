<?php
require_once 'Custom_CI_Controller.php';

class Generate extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("User_model");
    	$this->load->library("qrgen");

    	$userID = $this->session->userdata("userID");
    	$qr_fin = $this->User_model->get_reflink_by_user($userID, "checkfin");
    	$qr_pol = $this->User_model->get_reflink_by_user($userID, "policyrvw");

    	$datagen = array();
    	// Generate Link
    	if ($qr_fin == null) {
    		$data = array("userID" => $userID,
    				      "last_update" => date("Y-m-d H:i:s"),
    				      "ref_type" => "checkfin",
    				      "active" => 1);
    		do {
				$ref_code = $this->generate_random(8, "alpha");
			} while ($this->User_model->get_reflink_by_code($ref_code, "checkfin") != null);
			$data['referral_code'] = $ref_code;
			$data['linkUrl'] = $this->config->item("checkfin_url").$ref_code;
			$datagen["link_checkfin"] = $this->config->item("checkfin_url").$ref_code;
			$this->User_model->add_reflink($data);
    	} else
    		$datagen["link_checkfin"] = $qr_fin->linkUrl;

    	if ($qr_pol == null) {
    		$data = array("userID" => $userID,
    				      "last_update" => date("Y-m-d H:i:s"),
    				      "ref_type" => "policyrvw",
    				      "active" => 1);
    		do {
				$ref_code = $this->generate_random(8, "alpha");
			} while ($this->User_model->get_reflink_by_code($ref_code, "policyrvw") != null);
			$data['referral_code'] = $ref_code;
			$data['linkUrl'] = $this->config->item("policyrvw_url").$ref_code;
			$datagen["link_policyrvw"] = $this->config->item("policyrvw_url").$ref_code;
			$this->User_model->add_reflink($data);
    	} else
    		$datagen["link_policyrvw"] = $qr_pol->linkUrl;

    	$datagen["qrgen"] = $this->qrgen;

        $this->load->view("Generate_view", $datagen);
    }

    public function link()
    {
        $this->load->model("User_model");
        $this->load->library("qrgen");

        $userID = $this->session->userdata("userID");
        $qr_fin = $this->User_model->get_reflink_by_user($userID, "checkfin");
        $qr_pol = $this->User_model->get_reflink_by_user($userID, "policyrvw");

        $datagen = array();
        // Generate Link
        if ($qr_fin == null) {
            $data = array("userID" => $userID,
                          "last_update" => date("Y-m-d H:i:s"),
                          "ref_type" => "checkfin",
                          "active" => 1);
            do {
                $ref_code = $this->generate_random(8, "alpha");
            } while ($this->User_model->get_reflink_by_code($ref_code, "checkfin") != null);
            $data['referral_code'] = $ref_code;
            $data['linkUrl'] = $this->config->item("checkfin_url").$ref_code;
            $datagen["link_checkfin"] = $this->config->item("checkfin_url").$ref_code;
            $this->User_model->add_reflink($data);
        } else
            $datagen["link_checkfin"] = $qr_fin->linkUrl;

        if ($qr_pol == null) {
            $data = array("userID" => $userID,
                          "last_update" => date("Y-m-d H:i:s"),
                          "ref_type" => "policyrvw",
                          "active" => 1);
            do {
                $ref_code = $this->generate_random(8, "alpha");
            } while ($this->User_model->get_reflink_by_code($ref_code, "policyrvw") != null);
            $data['referral_code'] = $ref_code;
            $data['linkUrl'] = $this->config->item("policyrvw_url").$ref_code;
            $datagen["link_policyrvw"] = $this->config->item("policyrvw_url").$ref_code;
            $this->User_model->add_reflink($data);
        } else
            $datagen["link_policyrvw"] = $qr_pol->linkUrl;

        $datagen["qrgen"] = $this->qrgen;

        $this->load->view("Generate_link_view", $datagen);
    }

    public function generateqr()
    {
        $this->load->model("User_model");
        $this->load->library("qrgen");

        $type = $this->input->get("type");
        $userID = $this->session->userdata("userID");

        $datagen = array();
        // Disable all link
        $this->User_model->update_reflink_user(array("active" => 0), $userID, $type);

        // Generate Link
        $data = array("userID" => $userID,
                      "last_update" => date("Y-m-d H:i:s"),
                      "ref_type" => $type,
                      "active" => 1);
        do {
            $ref_code = $this->generate_random(8, "alpha");
        } while ($this->User_model->get_reflink_by_code($ref_code, $type) != null);
        $data['referral_code'] = $ref_code;
        $data['linkUrl'] = (($type == "checkfin") ? $this->config->item("checkfin_url") : $this->config->item("policyrvw_url")).$ref_code;
        $this->User_model->add_reflink($data);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Generate QR Code", json_encode($data));

        redirect(site_url("Generate"));
    }
}