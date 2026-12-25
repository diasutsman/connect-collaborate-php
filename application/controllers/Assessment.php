<?php
require_once 'Custom_CI_Controller.php';

class Assessment extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("User_model");
        $this->load->model("Polis_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $data["answers"] = $this->Polis_model->get_one_polis_answers_by_user($userID);
        $data["answer"] = $this->Polis_model->get_one_polis_answers_by_id(($data["answers"] != null) ? $data["answers"]->answerID : "");
        $this->load->view("Assessment_view");
    }

    public function answer() 
    {
         // Load Model
        $this->load->model("User_model");
        $this->load->model("Polis_model");

        $data = array();

        $point1 = $this->input->post("point1");
        $point2 = $this->input->post("point2");
        $point3 = $this->input->post("point3");
        $point4 = $this->input->post("point4");
        $point5 = $this->input->post("point5");
        $point6 = $this->input->post("point6");
        $point7 = $this->input->post("point7");
        $point8 = $this->input->post("point8");
        $point9 = $this->input->post("point9");

        $jobdesc = $this->input->post("jobdesc");
        $jobsats = $this->input->post("jobsats");
        $jobneg = $this->input->post("jobneg");
        $jobpros = $this->input->post("jobpros");
        $jobhope = $this->input->post("jobhope");
        $fullname = $this->input->post("fullname");
        $datebirth = $this->input->post("datebirth");
        $jobnow = $this->input->post("jobnow");
        $marriage = $this->input->post("marriage");
        $joblength = $this->input->post("joblength");
        $phonenum = (string) $this->input->post("phonenum");
        $crisis_cover = (string) $this->input->post("crisis_cover");
        $email = (string) $this->input->post("email");
        
        $data = array(
            "name" => (string) $fullname,
            "datebirth" => (string) $datebirth,
            "jobnow" => (string) $jobnow,
            "marriage" => (string) $marriage,
            "crisis_cover" => $crisis_cover,
            "nohandphone" => $phonenum,
            "joblength" => (string) $joblength,
            "email" => $email,
            "point1" => (string) $point1,
            "point2" => (string) $point2,
            "point3" => (string) $point3,
            "point4" => (string) $point4,
            "point5" => (string) $point5,
            "point6" => (string) $point6,
            "point7" => (string) $point7,
            "point8" => (string) $point8,
            "point9" => (string) $point9,
            "jobdesc" => (string) $jobdesc,
            "jobsats" => (string) $jobsats,
            "jobneg" => (string) $jobneg,
            "jobpros" => (string) $jobpros,
            "jobhope" => (string) $jobhope,
            "dateReg" => date('Y-m-d H:i')
        );

        $id = $this->Polis_model->addassessment($data);
        
        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $empName = ($users && isset($users->employee_name)) ? $users->employee_name : "User";
        $this->insert_notif($empName." telah mengisi work life assessment secara mandiri.", "#", "Admin");
        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Work Life Assessment", json_encode($data));
        echo $id;
    }

    public function success()
    {
        $this->load->model("Polis_model");
        $this->load->helper("cc_wla");

        // Get Parameter
        $id = $this->input->get("id");

        if ($id != "") {
            $assessment = $this->Polis_model->get_assessment_by_id((int) $id);
            if ($assessment == null) {
                show_404();
                return;
            }
            $data = array(
                "id"         => (int) $id,
                "assessment" => $assessment,
                "wla"        => cc_wla_compute_result($assessment),
            );
            $this->load->view("Success_view10", $data);
        } else {
            show_404();
        }
    }
}