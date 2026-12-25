<?php
require_once 'Custom_CI_Controller.php';

class Klaim extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("User_model");
        $this->load->model("Klaim_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $klaims = $this->Klaim_model->get_all_klaim_answers($userID);
        $data["klaims"] = $klaims;
        if (sizeof($klaims) > 0)
            $this->load->view("Has_klaim_view", $data);
        else
            $this->load->view("Klaim_view", $data);
    }

    public function start()
    {
        $this->load->model("User_model");
        $this->load->model("Klaim_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $this->load->view("Klaim_view", $data);
    }

    public function view()
    {
        $this->load->model("User_model");
        $this->load->model("Klaim_model");

        // Get Parameter
        $id = $this->input->get("id");
        $userID = $this->session->userdata("userID");

        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $data["klaims"] = $this->Klaim_model->get_one_klaim_answers($id);
        $this->load->view("View_klaim_answer", $data);
    }

    public function answer() 
    {
         // Load Model
        $this->load->model("User_model");
        $this->load->model("Klaim_model");

        $data = array();

        $manfaat = $this->input->post("manfaat");
        $no_polis = $this->input->post("no_polis");
        $nama_perusahaan = $this->input->post("nama_perusahaan");
        $nama_karyawan = $this->input->post("nama_karyawan");
        $no_peserta = $this->input->post("no_peserta");
        $nama_pasien = $this->input->post("nama_pasien");
        $no_pasien = $this->input->post("no_pasien");
        $hubungan = $this->input->post("hubungan");
        $nominal_klaim = str_replace(",","", $this->input->post("nominal_klaim"));
        $ket_diagnosa = $this->input->post("ket_diagnosa");

        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $data = array(
            "userID" => $userID,
            "manfaat" => $manfaat,
            "no_polis" => $no_polis,
            "nama_perusahaan" => $nama_perusahaan,
            "nama_karyawan" => $nama_karyawan,
            "no_peserta" => $no_peserta,
            "nama_pasien" => $nama_pasien,
            "no_pasien" => $no_pasien,
            "hubungan" => $hubungan,
            "nominal_klaim" => $nominal_klaim,
            "ket_diagnosa" => $ket_diagnosa,
            "stats" => "P",
            "last_update" => date('Y-m-d H:i')
        );

        $this->Klaim_model->add($data);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Submit Klaim Polis", json_encode($data));
    }

    public function success()
    {
        $this->load->view("Success_view5");
    }
}