<?php
require_once 'Custom_CI_Controller.php';

class Productivity extends Custom_CI_Controller
{

    function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $this->load->model("User_model");

        $tab = $this->input->get("tab");
        $hide = $this->input->get("hide");
        $userID = $this->session->userdata("userID");
        $data = array();
        if ($this->session->userdata("position") == "Partner") {
            $data["leaderboard_points"] = $this->User_model->get_leaderboard_points("Partner");
            $data["leaderboard_clients"] = $this->User_model->get_leaderboard_clients("Partner");
            $data['leaderboard_klaim'] = $this->User_model->get_leaderboard_klaim("Partner");
            $data["leaderboard_api"] = $this->User_model->get_leaderboard_api();
            $data["leaderboard_polis"] = $this->User_model->get_leaderboard_polis();
        } else {
            $data["leaderboard_points"] = $this->User_model->get_leaderboard_points();
            $data["leaderboard_clients"] = $this->User_model->get_leaderboard_clients();
            $data["leaderboard_partners"] = $this->User_model->get_leaderboard_partners();
            $data["leaderboard_api"] = $this->User_model->get_leaderboard_api();
            $data["leaderboard_polis"] = $this->User_model->get_leaderboard_polis();
            $data['leaderboard_klaim'] = $this->User_model->get_leaderboard_klaim();
        }

        $data["clients"] = $this->User_model->get_clients($userID);
        $data["partners"] = $this->User_model->get_partners($userID);
        $data["nasabah"] = $this->User_model->get_nasabah($userID);
        $data["prospek"] = $this->User_model->get_prospek($userID);
        $data['tab'] = $tab;
        $data['hide'] = $hide;
        $this->load->view("Productivity_view", $data);
    }

    public function mobile() {
        $this->load->model("User_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["clients"] = $this->User_model->get_clients($userID);
        $data["partners"] = $this->User_model->get_partners($userID);
        $data["nasabah"] = $this->User_model->get_nasabah($userID);
        $data["prospek"] = $this->User_model->get_prospek($userID);
        $this->load->view("Productivity_mobile_view", $data);
    }

    public function get_userweb()
	{
		$this->load->model("User_model");
		$d = $this->input->post("d");
        $b = $this->input->post("b");

		$data = $this->User_model->get_userweb($d,$b);
		echo json_encode($data);
	}

   
    public function add_prospect()
    {
        $this->load->view("Add_prospect_view");
    }

    public function add_alteration()
    {
        $this->load->view("Add_alteration_view");
    }

    public function market_research()
    {
        $this->load->view("Market_research_view");
    }

    public function insert()
    {
        // Load Model
        $this->load->model("User_model");

        $data = array();

        $name = $this->input->post("name");
        $gender = $this->input->post("gender");
        $address = $this->input->post("address");
        $phone = $this->input->post("phone");
        $email = $this->input->post("email");
        $region = $this->input->post("region");
        $jobs = $this->input->post("jobs");
        $budget = $this->input->post("budget");
        $estimate = $this->input->post("estimate");
        $datefrom = $this->input->post("datefrom");
        $dateto = $this->input->post("dateto");

        $data = array(
            "employee_name" => $name,
            "Sex" => $gender,
            "Address" => $address,
            "Phone" => $phone,
            "Email" => $email,
            "region" => $region,
            "jobs" => $jobs,
            "budget" => $budget,
            "estimate" => $estimate,
            "datefrom" => $datefrom,
            "dateto" => $dateto,
            "last_update" => date('Y-m-d H:i'),
            "advisorID" => $this->session->userdata("userID"),
            "Position" =>"Prospect"
        );


        $this->User_model->add($data);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Add New Prospect", json_encode($data));

        // Auto-sync GrowthHub Core Daily Habits linked to Project 100 new prospect
        $this->load->model("Growthhub_model", "gh_sync");
        $this->gh_sync->sync_auto_core_habits((int) $this->session->userdata("userID"), array('project100_prospect'));

        redirect(site_url("Productivity/success2"));
    }

    public function insertbingo()
    {
        // Load Model
        $this->load->model("User_model");

        $data = array();

        $name = $this->input->post("name");
        
        $address = $this->input->post("address");
        $phone = $this->input->post("phone");
        $email = $this->input->post("email");
        $nik = $this->input->post("nik");
        $jenis = $this->input->post("jenis");
        $polis = $this->input->post("polis");
        $spaj = $this->input->post("spaj");
        $premi_bulanan = $this->input->post("premi_bulanan");
        $produk = $this->input->post("produk");
        $termin = $this->input->post("termin");
        $api = $this->input->post("api");

        $data = array(
            "employee_name" => $name,
            "Address" => $address,
            "Phone" => $phone,
            "Email" => $email,
            "nik" => $nik,
            "nopolis" => $polis,
            "nospkj" => $spaj,
            "premi_bulanan" => $premi_bulanan,
            "produk" => $produk,
            "termin" => $termin,
            "api" => $api,
            "stats" => "P",
            "last_update" => date('Y-m-d H:i'),
            "advisorID" => $this->session->userdata("userID"),
            "Position" =>"Nasabah"
        );


        if(!empty($_FILES['ilustrasi']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/attachment/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '4096';
            $config['file_name'] = 'ilust_'.md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config,'upload1');
            if ( ! $this->upload1->do_upload('ilustrasi')){
                $error = $this->upload1->display_errors();
            }

            $file=$this->upload1->data();
            $data["ilustrasi"] = $file['file_name'];
        }

        // if(!empty($_FILES['ktp']['name'])){
        //     // Jika gambar ada
        //     $configs2['upload_path'] = './uploads/attachment/';
        //     $configs2['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
        //     $configs2['max_size'] = '4096';
        //     $configs2['file_name'] = 'ktp_'.md5(time());
        //     $configs2['overwrite'] = true;                       
        //     $this->load->library('upload', $configs2,'upload2');
        //     if ( ! $this->upload2->do_upload('ktp')){
        //         $error = $this->upload2->display_errors();
        //     }

        //     $files2=$this->upload2->data();
        //     $data["ktp"] = $files2['file_name'];
        // }

        if(!empty($_FILES['bukti']['name'])){
            // Jika gambar ada
            $configs3['upload_path'] = './uploads/attachment/';
            $configs3['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs3['max_size'] = '4096';
            $configs3['file_name'] = 'bukti_'.md5(time());
            $configs3['overwrite'] = true;                       
            $this->load->library('upload', $configs3,'upload3');
            if ( ! $this->upload3->do_upload('bukti')){
                $error = $this->upload3->display_errors();
            }

            $files3 = $this->upload3->data();
            $data["bukti"] = $files3['file_name'];
        }

        $this->User_model->add($data);

        // Insett Notification
        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $this->insert_notif($users->employee_name." mengirimkan data bingo dengan nama ".$name, $users->employee_name." mengirimkan data bingo dengan nama  ".$name." untuk produk ".($produk == "konvensional" ? "New Polis" : "Update Polis ")." dengan API sebesar ".$api, "#", "Admin");

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Add New Bingo", json_encode($data));

        redirect(site_url("Productivity/success"));
    }

    public function insertalteration()
    {
        // Load Model
        $this->load->model("User_model");
        $this->load->model("Alteration_model");
        $this->load->model("Settings_model");
        $this->load->model("Poin_model");

        $settings = $this->Settings_model->get_all_settings();
        $data = array();

        $name = $this->input->post("name");
        
        $address = $this->input->post("address");
        $phone = $this->input->post("phone");
        $email = $this->input->post("email");
        $nik = $this->input->post("nik");
        $jenis = $this->input->post("jenis");
        $polis = $this->input->post("polis");
        $spaj = $this->input->post("spaj");
        $api = $this->input->post("new_api");
        $old_api = $this->input->post("old_api");

        $data = array(
            "employee_name" => $name,
            "Address" => $address,
            "Phone" => $phone,
            "Email" => $email,
            "nik" => $nik,
            "nopolis" => $polis,
            "nospkj" => $spaj,
            "old_api" => $old_api,
            "api" => $api,
            "stats" => "P",
            "last_update" => date('Y-m-d H:i'),
            "advisorID" => $this->session->userdata("userID"),
            "Position" =>"Nasabah",
            "is_alteration" => 1
        );


        if(!empty($_FILES['ilustrasi']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/attachment/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '4096';
            $config['file_name'] = 'ilust_'.md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config,'upload1');
            if ( ! $this->upload1->do_upload('ilustrasi')){
                $error = $this->upload1->display_errors();
            }

            $file=$this->upload1->data();
            $data["ilustrasi"] = $file['file_name'];
        }

        if(!empty($_FILES['ktp']['name'])){
            // Jika gambar ada
            $configs2['upload_path'] = './uploads/attachment/';
            $configs2['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs2['max_size'] = '4096';
            $configs2['file_name'] = 'ktp_'.md5(time());
            $configs2['overwrite'] = true;                       
            $this->load->library('upload', $configs2,'upload2');
            if ( ! $this->upload2->do_upload('ktp')){
                $error = $this->upload2->display_errors();
            }

            $files2=$this->upload2->data();
            $data["ktp"] = $files2['file_name'];
        }

        if(!empty($_FILES['bukti']['name'])){
            // Jika gambar ada
            $configs3['upload_path'] = './uploads/attachment/';
            $configs3['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs3['max_size'] = '4096';
            $configs3['file_name'] = 'bukti_'.md5(time());
            $configs3['overwrite'] = true;                       
            $this->load->library('upload', $configs3,'upload3');
            if ( ! $this->upload3->do_upload('bukti')){
                $error = $this->upload3->display_errors();
            }

            $files3 = $this->upload3->data();
            $data["bukti"] = $files3['file_name'];
        }

        $users = $this->User_model->get_one_user_by_polis_spaj($polis, $spaj);
        if ($users != null) {
             $dataToInsert = array("api_userID" => $users->userID, "userID" => $this->session->userdata("userID"), "last_update" => date("Y-m-d H:i:s"), "old_api" => $users->api, 
                            "old_ilustrasi" => $users->ilustrasi, "old_ktp" => $users->ktp, "old_bukti" => $users->bukti,
                                "new_api" => $api, "new_ilustrasi" => $data["ilustrasi"], "new_ktp" => $data["ktp"], "new_bukti" => $data["bukti"]);
            $this->Alteration_model->add($dataToInsert);

            $dataHist = array("referral_code" => "", "refer_userID" => $users->userID, "judul" => "Insert Alteration", "ref_type" => "alteration", "poin" => $settings->alter_poin, "userID" => $this->session->userdata("userID"), "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
            $this->Poin_model->add($dataHist);


            $admin = $this->User_model->get_one_user_by_id($this->session->userdata("userID"));
            $dataPoint = array("poin" => $admin->poin + $settings->alter_poin, "tmp_poin" => $admin->tmp_poin + $settings->alter_poin);
            $this->User_model->update($dataPoint, $userID);


            $this->User_model->update($data, $users->userID);

            // Insert History
            $histID = $this->insertHistory($this->session->userdata("userID"), "Update Alteration", json_encode($data));
        } else {
            $data["stats"] = "P";
            $id = $this->User_model->add($data);

            $dataToInsert = array("api_userID" => $id, "userID" => $this->session->userdata("userID"), "last_update" => date("Y-m-d H:i:s"), "old_api" => $api, 
                            "old_ilustrasi" => $data["ilustrasi"], "old_ktp" => $data["ktp"], "old_bukti" => $data["bukti"],
                                "new_api" => $api, "new_ilustrasi" => $data["ilustrasi"], "new_ktp" => $data["ktp"], "new_bukti" => $data["bukti"]);
            $this->Alteration_model->add($dataToInsert);

            // Insert History
            $histID = $this->insertHistory($this->session->userdata("userID"), "Add New Alteration", json_encode($dataToInsert));
        }

        redirect(site_url("Productivity/success3"));
    }

    public function updateapi() {
         // Load Model
        $this->load->model("User_model");
        $this->load->model("Alteration_model");
        $this->load->model("Settings_model");

        $data = array();

        $userID = $this->session->userdata("userID");
        $id = $this->input->post("id");
        $api = str_ireplace(".", "", (string) ($this->input->post("api") ?? ''));

        $data = array(
            "api" => $api,
            "last_update" => date('Y-m-d H:i'),
        );

        $settings = $this->Settings_model->get_all_settings();
        $users = $this->User_model->get_one_user_by_id($id);
        if(!empty($_FILES['ilustrasi']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/attachment/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '4096';
            $config['file_name'] = 'ilust_'.md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config,'upload1');
            if ( ! $this->upload1->do_upload('ilustrasi')){
                $error = $this->upload1->display_errors();
            }

            $file=$this->upload1->data();
            $data["ilustrasi"] = $file['file_name'];
        } else
            $data["ilustrasi"] = "";

        if(!empty($_FILES['ktp']['name'])){
            // Jika gambar ada
            $configs2['upload_path'] = './uploads/attachment/';
            $configs2['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs2['max_size'] = '4096';
            $configs2['file_name'] = 'ktp_'.md5(time());
            $configs2['overwrite'] = true;                       
            $this->load->library('upload', $configs2,'upload2');
            if ( ! $this->upload2->do_upload('ktp')){
                $error = $this->upload2->display_errors();
            }

            $files2=$this->upload2->data();
            $data["ktp"] = $files2['file_name'];
        } else
            $data["ktp"] = "";

        if(!empty($_FILES['bukti']['name'])){
            // Jika gambar ada
            $configs3['upload_path'] = './uploads/attachment/';
            $configs3['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $configs3['max_size'] = '4096';
            $configs3['file_name'] = 'bukti_'.md5(time());
            $configs3['overwrite'] = true;                       
            $this->load->library('upload', $configs3,'upload3');
            if ( ! $this->upload3->do_upload('bukti')){
                $error = $this->upload3->display_errors();
            }

            $files3 = $this->upload3->data();
            $data["bukti"] = $files3['file_name'];
        } else
            $data["bukti"] = "";

        $dataToInsert = array("api_userID" => $id, "userID" => $this->session->userdata("userID"), "last_update" => date("Y-m-d H:i:s"), "old_api" => $users->api, 
                            "old_ilustrasi" => $users->ilustrasi, "old_ktp" => $users->ktp, "old_bukti" => $users->bukti,
                            "new_api" => $api, "new_ilustrasi" => $data["ilustrasi"], "new_ktp" => $data["ktp"], "new_bukti" => $data["bukti"]);
        $this->Alteration_model->add($dataToInsert);

        $this->User_model->update($data, $id);


        $admin = $this->User_model->get_one_user_by_id($userID);
        $dataPoint = array("poin" => $admin->poin + $settings->alter_poin, "tmp_poin" => $admin->tmp_poin + $settings->alter_poin);
        $this->User_model->update($dataPoint, $userID);


        $this->insert_notif($this->session->userdata("name")." melakukan alteration API untuk ".$users->employee_name, $this->session->userdata("name")." melakukan alteration API untuk ".$users->employee_name." menjadi ".number_format($api), "#", "Admin");

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Add New Alteration API", json_encode($dataToInsert));

        $dataObj = array("new_api" => $api,
                        "ilustrasi" => $data["ilustrasi"],
                        "ktp" => $data["ktp"],
                        "bukti" => $data["bukti"]);


        echo json_encode($dataObj);
    }

    public function success() {
        $this->load->view("Success_view");
    }

    public function success2() {
        $this->load->view("Success_view2");
    }

    public function success3() {
        $this->load->view("Success_view6");
    }
    
    public function Delete(){
		$this->load->model("User_model");
		$req = $this->input->get("d");

        // $req='0';
		$this->User_model->delete_user($req);

		// redirect(site_url("Productivity"));
	}

    public function insertnotes()
    {
        // Load Model
        $this->load->model("User_model");

        $data = array();

        $notes = $this->input->post("notes");
        
        $id = $this->input->post("id");
        // $phone = $this->input->post("phone");
        
        $data = array(
            "notes" => $notes
        );

        $this->User_model->add_note($data,$id);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Add Notes", json_encode($data), $id);


        // redirect(site_url("Productivity/success"));
        echo 0;
    }

    public function updatestatus()
    {
        $this->load->model("User_model");
        $status = $this->input->get('status');
        $id = $this->input->get('id');
        $position = $this->input->get('position'); // corrected variable name

        $userID = $this->session->userdata("userID");

        $data = array(
            "status" => $status
        );

        $this->User_model->update_status($data, $id);

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Update Status", json_encode($data), $id);
        
        // $datass = $this->User_model->get_userweb($userID, $position); // corrected variable name
        
        // echo json_encode($datass);
        // redirect(site_url("Productivity/success"));
    }

    public function answer_research() 
    {
        // Load Model
        $this->load->model("User_model");
        $this->load->model("Poin_model");
        $this->load->model("Settings_model");
        $this->load->model("Checkfin_model");

        $data = array();

        $name = $this->input->post("name");
        $gender = $this->input->post("gender");
        $email = $this->input->post("email");
        $address = $this->input->post("address");
        $phone = $this->input->post("phone");
        $dob = $this->input->post("dob");
        $tanggungan = str_replace(".", "", (string) ($this->input->post("tanggungan") ?? ''));
        $tanggungan2 = str_replace(".", "", (string) ($this->input->post("tanggungan2") ?? ''));

        $goals = $this->input->post("goals");
        $goals_lainnya = $this->input->post("goals_lainnya");
        $saving = $this->input->post("saving");
        $dana = $this->input->post("dana");
        $pensiun = $this->input->post("pensiun");
        $spending = $this->input->post("spending");
        $amount = $this->input->post("amount");
        $budget = $this->input->post("budget");
        $proteksi = $this->input->post("proteksi");
        $investasi = $this->input->post("investasi");
        $rencana = $this->input->post("rencana");
        $fund = $this->input->post("fund");

        $jsonDetail = $this->input->post("jsonDetail");
        $jsonDetailRS = $this->input->post("jsonDetailRS");
        $jsonDetailJiwa = $this->input->post("jsonDetailJiwa");

        $dataList = json_decode($jsonDetail);
        $dataListRS = json_decode($jsonDetailRS);
        $dataListJiwa = json_decode($jsonDetailJiwa);

        $userID = $this->session->userdata("userID");
        $users = $this->User_model->get_one_user_by_id($userID);
        $data = array(
            "userID" => $userID,
            "nama_kontak" => $name,
            "gender_kontak" => $gender,
            "email_kontak" => $email,
            "address_kontak" => $address,
            "phone_kontak" => $phone,
            "dob_kontak" => date("Y-m-d", strtotime($dob)),
            "tanggungan" => $tanggungan,
            "tanggungan2" => $tanggungan2,
            "goals" => $goals,
            "goals_lainnya" => $goals_lainnya,
            "saving" => $saving,
            "dana" => $dana,
            "pensiun" => $pensiun,
            "spending" => $spending,
            "amount" => $amount,
            "budget" => $budget,
            "proteksi" => $proteksi,
            "investasi" => $investasi,
            "rencana" => $rencana,
            "fund" => $fund,
            "last_update" => date('Y-m-d H:i'),
            "is_research" => 1
        );

        if(!empty($_FILES['photo']['name'])){
            // Jika gambar ada
            $configs3['upload_path'] = './uploads/profile/';
            $configs3['allowed_types'] = 'bmp|gif|jpg|jpeg|png';
            $configs3['max_size'] = '4096';
            $configs3['file_name'] = 'photo_'.md5(time());
            $configs3['overwrite'] = true;                       
            $this->load->library('upload', $configs3,'upload3');
            if ( ! $this->upload3->do_upload('photo')){
                $error = $this->upload3->display_errors();
            }

            $files3 = $this->upload3->data();
            $data["foto_kontak"] = $files3['file_name'];
        } else
            $data["foto_kontak"] = "";

        $id = $this->Checkfin_model->add($data);

        foreach($dataList as $d) {
            $dataInsert = array("answerID" => $id,
                                "col" => $d->col,
                                "row" => $d->row,
                                "val" => $d->val);
            $this->Checkfin_model->add_table("checkfin_kritis", $dataInsert);
        }

        foreach($dataListRS as $d) {
            $dataInsert = array("answerID" => $id,
                                "col" => $d->col,
                                "row" => $d->row,
                                "val" => $d->val);
            $this->Checkfin_model->add_table("checkfin_rs", $dataInsert);
        }

        foreach($dataListJiwa as $d) {
            $dataInsert = array("answerID" => $id,
                                "col" => $d->col,
                                "row" => $d->row,
                                "val" => $d->val);
            $this->Checkfin_model->add_table("checkfin_jiwa", $dataInsert);
        }

        // Add points to partner and advisor
        $settings = $this->Settings_model->get_all_settings();
        $partner = $this->User_model->get_one_user_by_id($userID);
        $point_today = $this->Poin_model->get_poin_hists_date($userID, "marketres", date("Y-m-d"), date("Y-m-d"));
        $point_weekly = $this->Poin_model->get_poin_hists_date($userID, "marketres", date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week')));
        $os_daily_point = ($settings->referral_poin < ($settings->daily_limit - $point_today)) ? $settings->referral_poin : ($settings->daily_limit - $point_today); 
        $os_weekly_point = ($settings->referral_poin < ($settings->weekly_limit - $point_weekly)) ? $settings->referral_poin : ($settings->weekly_limit - $point_weekly);
        if ($partner != null && ($point_today < $settings->daily_limit || $settings->daily_limit <= 0) && ($point_weekly < $settings->weekly_limit || $settings->weekly_limit <= 0)) {
            

            $dataPoint = array("poin" => $partner->poin + $settings->os_daily_point, "tmp_poin" => $partner->tmp_poin + $settings->os_daily_point);
            $this->User_model->update($dataPoint, $partner->userID);

            // Add Poin Log
            $dataHist = array("referral_code" => "", "refer_userID" => $name, "judul" => "Market Research ".$name, "ref_type" => "marketres", "poin" => $os_daily_point, "userID" => $partner->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
            $this->Poin_model->add($dataHist);

            $advisor = $this->User_model->get_one_user_by_id($partner->advisorID);
            if ($advisor != null) {
                $dataPoint = array("poin" => $advisor->poin + $settings->referral_advisor_poin, "tmp_poin" => $advisor->tmp_poin + $settings->referral_advisor_poin);
                $this->User_model->update($dataPoint, $advisor->userID);

                $dataHist = array("referral_code" => "", "refer_userID" => $name, "judul" => "Market Research ".$name, "ref_type" => "marketres", "poin" => $settings->referral_advisor_poin, "userID" => $advisor->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
                $this->Poin_model->add($dataHist);
            }          
        }

        $this->insert_notif($users->employee_name." mengirimkan market research untuk kontak ".$name, $users->employee_name." mengirimkan market research untuk kontak ".$name." (".$email.")", "#", "Admin");

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Input Market Research", json_encode($data));

        echo $id;
    }

    public function result()
    {
        $this->load->model("User_model");
        $this->load->model("Checkfin_model");
        $this->load->library("qrgen");
        $this->load->helper("cc_scoring");

        // Get Parameter
        $id = $this->input->get("id");
        $userID = $this->session->userdata("userID");

        // Get Data
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        if (!$id) {
            $list = $this->Checkfin_model->get_top_checkfin_requests($userID);
            if (is_array($list) && count($list) > 0) {
                $id = $list[0]->answerID;
            }
        }
        $data["checkfins"] = $id ? $this->Checkfin_model->get_one_checkfin_requests($id) : null;
        $data["fhc_metrics"] = cc_compute_health_check_metrics($data["checkfins"]);

        $ref_code = base64_encode((string) $id);
        $data['referral_code'] = rawurlencode($ref_code);
        $data['linkUrl'] = $this->config->item("resultfin_url") . $ref_code;
        $data["qrgen"] = $this->qrgen;

        $this->load->view("Checkfinresult_view", $data);
    }
}

