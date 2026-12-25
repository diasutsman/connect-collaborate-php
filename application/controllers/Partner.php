<?php
require_once 'Custom_CI_Controller.php';

class Partner extends Custom_CI_Controller{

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
        $data['clients'] = $this->User_model->get_user_by_postition_partner($userID);
        $data['clients2'] = $this->User_model->get_user_by_postition_partner_A($userID);
        $data['clients3'] = $this->User_model->get_user_by_postition_partner_R($userID);
        $this->load->view("Partner_view", $data);
    }

    public function form() {
        $this->load->model("User_model");

        // Get Parameter
        $user = $this->input->get("user");
        $req = $this->input->get("req");

        $data = array();
        $data["req"] = $req;
        $data["users"] = $this->User_model->get_one_user_by_id($user);
        $this->load->view("Add_partnership_view", $data);
    }

    public function register()
    {
        // Load Model
        $this->load->model("User_model");
        $this->load->model("Partnership_model");

        $data = array();
        $users = $this->input->post("users");
        $req = $this->input->post("req");
        $kode_agent = $this->input->post("kode_agent");
        $nama_agent = $this->input->post("nama_agent");
        $tgl_keluar = $this->input->post("tgl_keluar");
        $tgl_bergabung = $this->input->post("tgl_bergabung");
        $tgl_aaji = $this->input->post("tgl_aaji");

        $data = array(
            "kode_agent" => $kode_agent,
            "nama_agent" => $nama_agent,
            "tgl_keluar" => ($tgl_keluar != "") ? date("Y-m-d", strtotime($tgl_keluar)) : null,
            "tgl_bergabung" => ($tgl_bergabung != "") ? date("Y-m-d", strtotime($tgl_bergabung)) : null,
            "tgl_aaji" => ($tgl_aaji != "") ? date("Y-m-d", strtotime($tgl_aaji)) : null,
            "stats" => "P",
            "last_update" => date('Y-m-d H:i')
        );
        $data2 = array(
            "kode_agent" => $kode_agent,
            "employee_name" => $nama_agent,
            "tgl_keluar" => ($tgl_keluar != "") ? date("Y-m-d", strtotime($tgl_keluar)) : null,
            "tgl_bergabung" => ($tgl_bergabung != "") ? date("Y-m-d", strtotime($tgl_bergabung)) : null,
            "tgl_aaji" => ($tgl_aaji != "") ? date("Y-m-d", strtotime($tgl_aaji)) : null,
            "last_update" => date('Y-m-d H:i')
        );


        if(!empty($_FILES['file_aaji']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/partner/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '4096';
            $config['file_name'] = 'aaji_'.md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config,'upload1');
            if ( ! $this->upload1->do_upload('file_aaji')){
                $error = $this->upload1->display_errors();
            }

            $file=$this->upload1->data();
            $data["file_aaji"] = $file['file_name'];
            $data2["file_aaji"] = $file['file_name'];
        }

        if(!empty($_FILES['file_pruforce']['name'])){
            // Jika gambar ada
            $configs2['upload_path'] = './uploads/partner/';
            $configs2['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs2['max_size'] = '4096';
            $configs2['file_name'] = 'pruf_'.md5(time());
            $configs2['overwrite'] = true;                       
            $this->load->library('upload', $configs2,'upload2');
            if ( ! $this->upload2->do_upload('file_pruforce')){
                $error = $this->upload2->display_errors();
            }

            $files2=$this->upload2->data();
            $data["file_pruforce"] = $files2['file_name'];
            $data2["file_pruforce"] = $files2['file_name'];
        }

        $this->Partnership_model->update($req, $data);
        $this->User_model->update($data2, $users);

        redirect(site_url("Partner"));
    }
}