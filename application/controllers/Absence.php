<?php
require_once 'Custom_CI_Controller.php';

class Absence extends Custom_CI_Controller{

    function __construct() { 
         parent::__construct();
    }

    public function index()
    {
        $this->load->model("Requests_model");
        $this->load->model("Hadiah_model");
        $this->load->model("User_model");
        $this->load->model("Radius_model");

        $userID = $this->session->userdata("userID");
        $data = array();
        $data['users'] = $this->User_model->get_one_user_by_id($userID);
        $data["radius"] = $this->Radius_model->get_active_radius();
        $this->load->view("Absence_view", $data);
    }

    public function presence()
    {
        $this->load->model("Requests_model");
        $this->load->model("Hadiah_model");
        $this->load->model("User_model");
        $this->load->model("Qrlist_model");
        $this->load->library("qrgen");

        $qr = $this->input->get("qr");

        $userID = $this->session->userdata("userID");
        $data = array();
        $data['qr'] = $this->Qrlist_model->get_qrlist_by_code($qr);
        $data['users'] = $this->User_model->get_one_user_by_id($userID);
        $data["qrgen"] = $this->qrgen;
        
        $this->load->view("Presence_view", $data);
    }

    public function list() 
    {
        $this->load->model("Attendance_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");
        $data = array();
        $data['attendance'] = $this->Attendance_model->get_all_type($userID);
        $this->load->view("Absence_list_view", $data);
    }

    public function submit_absence() {
        $this->load->model("Attendance_model");
        $this->load->model("Settings_model");
        $this->load->model("Qrlist_model");
        $this->load->model("User_model");
        $this->load->model("Quest_model");

        // Get Parameter
        $location = $this->input->post("location");
        $ket = $this->input->post("ket");
        $city = $this->input->post("city");
        $country = $this->input->post("country");
        $lat = $this->input->post("lat");
        $lang = $this->input->post("lang");
        $qr = $this->input->post("qr");


        $settings = $this->Settings_model->get_all_settings();
        $att = $this->Attendance_model->get_one_type($this->session->userdata("userID"));

        
        $selisihDetik = 0;
        if ($att != null) {
            // Tanggal pertama
            $tanggal1 = strtotime($att->attendanceDt);

            // Tanggal kedua
            $tanggal2 = strtotime(date("Y-m-d H:i:s"));

            // Dapatkan selisih dalam detik
            $selisihDetik = $tanggal2 - $tanggal1;
        }

        $dataToInsert = array();
        if ($qr != "" || $att == null || $selisihDetik > $settings->delay_seconds) 
        {        
            $dataToInsert = array("latitude" => $lat,
                                  "langitude" => $lang,
                                  "keterangan" => $ket,
                                  "city" => $city,
                                  "country" => $country,
                                  "location" => $location,
                                  "qr" => $qr,
                                  "userID" => $this->session->userdata("userID"),
                                  "attendanceDt" => date("Y-m-d H:i:s"));
            if(!empty($_FILES['photo']['name'])){
                // Jika gambar ada
                $config['upload_path'] = './uploads/attachment/';
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size'] = '8192';
                $config['file_name'] = md5(time());
                $config['overwrite']=true;                      
                $this->load->library('upload', $config);
                if ( ! $this->upload->do_upload('photo')){
                    $error = $this->upload->display_errors();
                }

                $file=$this->upload->data();
                $dataToInsert["photo"] = $file['file_name'];
            }
            $id = $this->Attendance_model->add($dataToInsert);

            $qrObj = $this->Qrlist_model->get_qrlist_by_code($qr);
            if ($qrObj->qrType == "quests") {
                $dataQuests = array("userID" => $this->session->userdata("userID"),
                                  "idQuestdet" => $qrObj->idQuestdet,
                                  "qrCode" => $qr,
                                  "latitude" => $lat,
                                  "langitude" => $lang,
                                  "finish" => 1,
                                  "last_update" => date("Y-m-d H:i:s"));
                $this->Attendance_model->add_quests($dataQuests);
            }

            if ($qrObj->qrType == "quests") {
                $events = $this->Quest_model->get_quest_by_id($qrObj->idQuestdet);
                $dataTimeline = array("userID" => $this->session->userdata("userID"),
                                  "activityText" => $this->session->userdata("name")." had participated in ".$events->titledet,
                                  "last_update" => date("Y-m-d H:i:s"));
                $this->User_model->add_timeline($dataTimeline);
            } else {
                $dataTimeline = array("userID" => $this->session->userdata("userID"),
                                  "activityText" => $this->session->userdata("name")." had absenced at ".$location,
                                  "last_update" => date("Y-m-d H:i:s"));
                $this->User_model->add_timeline($dataTimeline);
            }

            $response = array("err_code" => 200, "err_msg" => $id);

            $this->session->set_userdata("success", "1");
        } else {
            $response = array("err_code" => 500, "err_msg" => "You can submit attendance at ".date("d M Y H:i:s", strtotime($att->attendanceDt."+5minutes")));
        }
        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Submit Attendance Data", json_encode($dataToInsert), json_encode($response));
        echo json_encode($response);
        
    }

    public function success()
    {
        // Get Parameter
        $id = $this->input->get("id");

        if ($id != "") {
            $this->load->view("Success_view7", $data);
        } else
            show_404();
    }

    public function success2()
    {
        // Get Parameter
        $id = $this->input->get("id");

        if ($id != "") {
            $this->load->view("Success_view8", $data);
        } else
            show_404();
    }
}