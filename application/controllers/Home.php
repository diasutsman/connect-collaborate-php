<?php
require_once 'Custom_CI_Controller.php';

class Home extends Custom_CI_Controller{

	function __construct() { 
         parent::__construct();
    }

    public function logout(){
        $flag = $this->input->get("flag");

        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Logout");

  		$this->session->unset_userdata("username");
        $this->session->unset_userdata("userID");
        $this->session->unset_userdata("type");
        $this->session->unset_userdata("ref");

        if ($flag == 1) {
            redirect(site_url("Login/mobile"));
        } else {
            if ($this->session->userdata("position") == "Advisor")
      		    redirect(site_url("Login"));
            else
                redirect(site_url("Login"));
        }
    }

    public function operate() {
        if ($this->session->userdata("success") == "1")
            echo 1;
        else
            echo 0;
        $this->session->unset_userdata("success");
    }

    public function index()
    {
        $this->load->model("User_model");
        $this->load->model("Settings_model");
        $this->load->model("Poin_model");
        $userID = $this->session->userdata("userID");
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $settings = $this->Settings_model->get_all_settings();
        $data["settings"] = $settings;

        $point_today = $this->Poin_model->get_poin_hists_date($userID, "marketres", date("Y-m-d"), date("Y-m-d"));
        $point_weekly = $this->Poin_model->get_poin_hists_date($userID, "marketres", date('Y-m-d', strtotime('monday this week')), date('Y-m-d', strtotime('sunday this week')));
        $data["os_daily_point"] = (($settings->daily_limit - $point_today) > 0) ? ($settings->daily_limit - $point_today) : 0; 
        $data["os_weekly_point"] = (($settings->weekly_limit - $point_weekly) > 0) ? ($settings->weekly_limit - $point_weekly) : 0;
        $data["unread_notifs"] = (int) $this->db->where('userID', (int) $userID)->where('notifRead', 0)->count_all_results('notification');

        $position = (string) $this->session->userdata("position");

        if ($position == POSITION_PARTNER)
            $this->load->view("Home_view", $data);
        else if ($position == POSITION_ADVISOR) {
            $this->load->model("Growthhub_model");
            $data["home_done_priorities"] = $this->Growthhub_model->get_daily_priorities_done($userID);
            $this->load->view("Home_connect_ai", $data);
        } else
            $this->load->view("Home_client_view", $data);
    }

    public function timeline() {
        // Get Model
        $this->load->model("User_model");
        $this->load->model("Settings_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");

        // Get Data
        $data = array();
        $settings = $this->Settings_model->get_all_settings();
        $data["settings"] = $settings;
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data["timelines"] = $this->User_model->getTimelineUser($userID);

        $this->load->view("Timeline_view", $data);
    }

    public function profile() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");

        // Get Data
        $data = array();
        $data["users"] = $this->User_model->get_one_user_by_id($userID);
        $data['agents'] = $this->User_model->get_agents();
        $data['unread_notifs'] = (int) $this->db->where('userID', (int) $userID)->where('notifRead', 0)->count_all_results('notification');

        $this->load->view("Profile_view", $data);
    }

    public function check_unit() {
        // Get Model
        $this->load->model("User_model");

        $userID = $this->session->userdata("userID");
        $userObj = $this->User_model->get_one_user_by_id($userID);

        echo json_encode($userObj);
    }

    public function save_profile() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $name = $this->input->post("name");
        $spouseNm = $this->input->post("spouseNm");
        $gender = $this->input->post("gender");
        $email = $this->input->post("email");
        $phone = $this->input->post("phone");
        $agent_code = $this->input->post("agent_code");
        $unit_code = $this->input->post("unit_code");
        $spouse_code = $this->input->post("spouse_code");

        $data = array("employee_name" => $name,
                      "spouseNm" => $spouseNm,
                      "agent_code" => $agent_code,
                      "unit_code" => $unit_code,
                      "spouse_code" => $spouse_code,
                      "Sex" => $gender,
                      "Email" => $email,
                      "Phone" => $phone);

        // Save data to Database
        $userID = $this->session->userdata("userID");
        $this->User_model->update($data, $userID);

        $this->session->set_userdata("name", $name);
        $this->session->set_userdata("email", $email);
        $this->session->set_userdata("gender", $gender);
        $this->session->set_userdata("phone", $phone);
        $this->session->set_userdata("agent_code", $agent_code);
        $this->session->set_userdata("unit_code", $unit_code);

        redirect(base_url()."home/profile");
    }

    public function save_name() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $name = $this->input->post("name");

        $error = "";
        $data = array("employee_name" => $name);
        if(!empty($_FILES['fnPhoto']['name'])){
            // Jika gambar ada
            $config['upload_path'] = './uploads/profile/';
            $config['allowed_types'] = 'pdf|txt|bmp|gif|jpg|jpeg|png|docx|doc|xlsx|xls';
            $config['max_size'] = '8192';
            $config['file_name'] = md5(time());
            $config['overwrite']=true;                      
            $this->load->library('upload', $config);
            if ( ! $this->upload->do_upload('fnPhoto')){
                $error = $this->upload->display_errors();
            }

            $file=$this->upload->data();
            $data["Photo"] = $file['file_name'];
            $this->session->set_userdata("photo", $file['file_name']);

            echo $data["Photo"];
        }

        // Save data to Database
        $userID = $this->session->userdata("userID");
        $this->User_model->update($data, $userID);


        echo "";
    }

    public function find_referral() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $referral = $this->input->post("referral");

        $users = $this->User_model->get_user_by_referral($referral);
        echo json_encode($users);
    }

    public function find_advisor() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $advisors = $this->User_model->get_advisor_list();

        $index = rand(0, sizeof($advisors) - 1);
        echo json_encode($advisors[$index]);
    }

    public function bind_advisor() {
        // Get Model
        $this->load->model("User_model");

        // Get Parameter
        $advisorID = $this->input->post("advisorID");
        $userID = $this->session->userdata("userID");

        // Bind Data
        $dataToUpdate = array("advisorID" => $advisorID);
        $this->User_model->update($dataToUpdate,$userID);

        echo 0;
    }

    public function changepass(){
        $this->load->view("Change_pass_view");
    }

    public function submitpass() {
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->session->userdata("userID");
        $oldpass = $this->input->post("oldpass");
        $newpass = $this->input->post("newpass");
        $confirm = $this->input->post("confirm");

        $data = array();
        $err = "";
        $user = $this->User_model->get_all_user_id($userID);
        if ($oldpass == "") {
            $err = "Old password must be filled !";
        } else if ($newpass == "") {
            $err = "New password must be filled !";
        } else if ($confirm == "") {
            $err = "Confirmation must be filled !";
        } else if ($this->encryption->decrypt($user->password) != $oldpass) {
            $err = "Old password does not match!";
        } else if ($newpass != $confirm) {
            $err = "New password and confirmation do not match";
        } else {
            $col = array("password" => $this->encryption->encrypt($newpass));
            $this->User_model->update($col, $userID);
            $err = "Password has been changed successfully !";
        }
        if ($err != "") {
            $data["err"] = $err;
            $this->load->view("Change_pass_view", $data);
        }
        // Insert History
        $histID = $this->insertHistory($this->session->userdata("userID"), "Change Password", $newpass, $err);
    }

    function isInsideGeofence($pointLat, $pointLng, $centerLat, $centerLng, $radiusMeters)
    {
        // Earth radius in meters
        $earthRadius = 6371000;

        // Convert degrees to radians
        $latFrom = deg2rad($pointLat);
        $lonFrom = deg2rad($pointLng);
        $latTo   = deg2rad($centerLat);
        $lonTo   = deg2rad($centerLng);

        // Haversine formula
        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        $distance = $earthRadius * $angle;

        return $distance <= $radiusMeters;
    }

    public function detectqr() {
        $this->load->model("Qrlist_model");
        $this->load->model("User_model");
        $this->load->model("Quest_model");
        $this->load->model("Attendance_model");
        $this->load->model("Poin_model");

        $qr = $this->input->post("qr");
        $location = $this->input->post("location");
        $city = $this->input->post("city");
        $country = $this->input->post("country");
        $lat = $this->input->post("lat");
        $lang = $this->input->post("lang");

        $qrObj = $this->Qrlist_model->get_qrlist_by_code($qr);

        $msg = "";
        if ($lat == "" || $lang == "" || $lat == null || $lang == null) {
            $msg = "Please enable your location first !";
        }
        else if ($qrObj != null) {
            $radiusList = $this->Qrlist_model->get_radius_qrlist($qrObj->qrCodeID);
            $currentTime = strtotime(date('H:i')); // Ambil waktu sekarang dalam format jam:menit
            $startTime = ($qrObj->start_time != "") ? strtotime($qrObj->start_time) : strtotime("00:00");
            $endTime = ($qrObj->end_time != "") ? strtotime($qrObj->end_time) : strtotime("23:59");

            $flagx = true;
            if ($qrObj->valid_start != "" && $qrObj->valid_until != "") {
                $currentTime3 = strtotime(date('Y-m-d H:i'));
                $startTime3 = strtotime($qrObj->valid_start);
                $endTime3 = strtotime($qrObj->valid_until);

                if ($currentTime >= $startTime3 && $currentTime <= $endTime3) {
                    $flagx = true;
                } else
                    $flagx = false;
            }

            $flagLoc = true;
            if (sizeof($radiusList) > 0) {
                $flagLoc = false;
                foreach($radiusList as $rad) {
                    if ($this->isInsideGeofence($lat, $lang, $rad->lat, $rad->lang, $rad->radiusWidth)) {
                        $flagLoc = true;
                        break;
                    }
                }
            }

            if ($flagLoc) {
                if ($flagx) {
                    if ($currentTime >= $startTime && $currentTime <= $endTime) {
                        $flagQuest = true;
                        $deadline = "";
                        if ($qrObj->qrType != "leader" || ($qrObj->qrType == "leader" && strtolower($this->session->userdata("position")) == "advisor")) {
                            if ($qrObj->qrType == "absence" || $qrObj->qrType == "quests" || $qrObj->qrType == "leader") {

                                if ($qrObj->qrType == "absence")
                                    $lastAtt = $this->Attendance_model->get_one_type_by_qr($this->session->userdata("userID"), $qrObj->qrCode);
                                else
                                    $lastAtt = $this->Attendance_model->get_one_type_quests($this->session->userdata("userID"), $qrObj->qrType);
                                
                                if ($lastAtt != null) {
                                    $currentTime2 = strtotime(date('Y-m-d H:i')); // Ambil waktu sekarang dalam format jam:menit
                                    $startTime2 = strtotime($lastAtt->attendanceDt);
                                    $endTime2 = strtotime(date("Y-m-d H:i", strtotime($lastAtt->attendanceDt." +".$qrObj->timeout."seconds")));
                                    if ($currentTime2 >= $startTime2 && $currentTime2 <= $endTime2) {
                                        $deadline = date("Y-m-d H:i", strtotime($lastAtt->attendanceDt." +".$qrObj->timeout."seconds"));
                                        $flagQuest = false;
                                    }
                                }
                            }
                            if ($flagQuest) {
                                $dataToInsert = array("latitude" => $lat,
                                                      "langitude" => $lang,
                                                      "keterangan" => $ket,
                                                      "city" => $city,
                                                      "country" => $country,
                                                      "location" => $location,
                                                      "qr" => $qr,
                                                      "userID" => $this->session->userdata("userID"),
                                                      "attendanceDt" => date("Y-m-d H:i:s"));
                                $id = $this->Attendance_model->add($dataToInsert);

                                if ($qrObj->qrType == "quests" || $qrObj->qrType == "leader") {
                                    $dataQuests = array("userID" => $this->session->userdata("userID"),
                                                      "idQuestdet" => $qrObj->idQuestdet,
                                                      "qrCode" => $qr,
                                                      "latitude" => $lat,
                                                      "langitude" => $lang,
                                                      "finish" => 1,
                                                      "last_update" => date("Y-m-d H:i:s"));
                                    $this->Attendance_model->add_quests($dataQuests);
                                   
                                } else if ($qrObj->qrType == "level up") {
                                    $dataUser = array("Position" => $qrObj->toPosition);
                                    $this->User_model->update($dataUser, $this->session->userdata("userID"));
                                }


                                if ($qrObj->qrType == "quests" || $qrObj->qrType == "leader") {
                                    // $events = $this->Quest_model->get_quest_by_id($qrObj->idQuestdet, $this->session->userdata("userID"));
                                    $dataTimeline = array("userID" => $this->session->userdata("userID"),
                                                      "activityText" => $this->session->userdata("name")." had participated in <b>".$qrObj->qrName."<b> on ".$location,
                                                      "last_update" => date("Y-m-d H:i:s"));
                                    $this->User_model->add_timeline($dataTimeline);
                                    $msg = "You have participated in  <b> ".$qrObj->qrName."  </b> on ".$location." at ".date("Y-m-d H:i:s")." You get ".$qrObj->pointget." Point";
                                } else if ($qrObj->qrType == "level up") {
                                    $dataTimeline = array("userID" => $this->session->userdata("userID"),
                                                      "activityText" => $this->session->userdata("name")." had leveled up to ".$qrObj->toPosition." at ".$location,
                                                      "last_update" => date("Y-m-d H:i:s"));
                                    $this->User_model->add_timeline($dataTimeline);
                                    $msg = "You have leveled up to <b>".$qrObj->toPosition." </b> on ".$location." at ".date("Y-m-d H:i:s")." You get ".$qrObj->pointget." Point";
                                } else {
                                    $dataTimeline = array("userID" => $this->session->userdata("userID"),
                                                      "activityText" => $this->session->userdata("name")." had absenced at ".$location,
                                                      "last_update" => date("Y-m-d H:i:s"));
                                    $this->User_model->add_timeline($dataTimeline);
                                    $msg = "You have absenced on <b>".$location." </b> at ".date("Y-m-d H:i:s")." You get ".$qrObj->pointget." Point";
                                }

                                // Insert History
                                $histID = $this->insertHistory($this->session->userdata("userID"), "Scan QR Code", json_encode($qrObj));


                                if ($qrObj->pointget > 0) {
                                    $dataHist = array("refer_userID" => $this->session->userdata("userID"), "judul" => "Get point from scanning QR ".$qrObj->qrName, "ref_type" => 'scanpoints', "poin" => $qrObj->pointget, "userID" => $this->session->userdata("userID"), "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
                                    $this->Poin_model->add($dataHist);

                                    $admin = $this->User_model->get_one_user_by_id($this->session->userdata("userID"));
                                    $dataPoint = array("poin" => $admin->poin + $qrObj->pointget, "tmp_poin" => $admin->tmp_poin + $qrObj->pointget);
                                    $this->User_model->update($dataPoint, $this->session->userdata("userID"));
                                }

                            } else 
                                $msg = ($qrObj->qrType == "absence") ? "Hey, kamu sudah berhasil absen hari ini. Tenang saja, satu kali aja cukup kok.. mohon menunggu hingga ".$deadline." untuk dapat melakukan scan lagi yaaa..." : "Mohon maaf, kamu sudah terdaftar di kelas <b> ".$lastAtt->qrName." </b>.. mohon menunggu hingga <b>".$deadline."  </b> untuk dapat melakukan scan lagi yaaa... Jangan sedih, kamu pasti bisa belajar apapun dari siapapun...";
                        } else 
                            $msg = "Sorry, scan is rejected you are not an advisor !";
                    } else 
                        $msg = "Mohon maaf, permintaan scan anda belum berhasil karena telah melewati batas waktu antara <b>".date("H:i", $startTime)." s/d ".date("H:i", $endTime)." </b> WIB. Jangan sedih, nanti dicoba lagi yaa...";
                } else 
                        $msg = "Mohon maaf, permintaan scan anda belum berhasil karena qr ini baru berlaku antara <b>".date("d M Y", $startTime3)." s/d ".date("d M Y", $endTime3).". </b> Jangan sedih, nanti dicoba lagi yaa...";
            } else {
                $msg = "Mohon maaf, anda berada di luar absensi scan qr yang ditentukan !";
            }
        } else
            $msg = "Mohon maaf, QR Code tidak dikenali !";

        echo $msg;
        // echo json_encode(["message" => $msg]);
    }
}