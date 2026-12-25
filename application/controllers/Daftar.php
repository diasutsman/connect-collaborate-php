<?php
require_once 'Custom_CI_Controller.php';

class Daftar extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function index()
    {
    	$this->load->model("User_model");
        $this->load->model("Klaim_model");
        $this->load->model("News_model");
        $userID = $this->session->userdata("userID");
        $idblog = $this->input->get("id");
        $data = array();
        $data["idblog"] = $idblog;
        $data["event"] = $this->News_model->get_blog_by_id($idblog);
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["advisor"] = $this->User_model->get_one_user_by_id($data["users"]->advisorID);
        $klaims = $this->Klaim_model->get_all_klaim_answers($userID);
        $data["klaims"] = $klaims;
        $this->load->view("Daftar_view", $data);
    }

    public function answer() 
    {
         // Load Model
        $this->load->model("User_model");
        $this->load->model("Daftar_model");

        $data = array();

        $idblog = $this->input->post("idblog");
        $name_reg = $this->input->post("name_reg");
        $datebirth = $this->input->post("datebirth");
        // $idtype = $this->input->post("idtype");
        // $marriage = $this->input->post("marriage");
        $nophone = $this->input->post("nophone");
        $email = $this->input->post("email");
        $nomorID = $this->input->post("nomorID");
        

        $data = array(
            "userID" => $this->session->userdata("userID"),
            "idblog" => $idblog,
            "name" => $name_reg,
            "datebirth" => $datebirth,
            // "idtype" => $idtype,
            "idNum" => $nomorID,
            // "marriage" => $marriage,
            "nohandphone" => $nophone,
            "email" => $email,
            "dateReg" => date('Y-m-d H:i')
        );

        if(!empty($_FILES['lampiran']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/attachment/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '4096';
            $config['file_name'] = 'ilust_'.md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config,'upload1');
            if ( ! $this->upload1->do_upload('lampiran')){
                $error = $this->upload1->display_errors();
            }

            $file=$this->upload1->data();
            $data["lampiran"] = $file['file_name'];
        }

        $this->Daftar_model->add($data);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Daftar Event", json_encode($data));

        redirect(site_url("Daftar/success"));
    }

    public function success()
    {
        $this->load->view("Success_view9");
    }
}