<?php
require_once "Custom_CI_Controller.php";
/**
* 
*/
class Login extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(false); 
		$this->load->helper("form");
		$this->load->library("html");
		$this->load->helper('captcha');
	}

	public function index(){
		// Get Parameter
		$type = $this->input->get("type");
		$ref = $this->input->get("ref");

		// Set Session
		$this->session->set_userdata("type", $type);
		$this->session->set_userdata("ref", $ref);

		$this->load->view("Login_view");
	}

	public function guest(){
		$this->load->view("Guest_view");
	}

	public function advisor(){
		$this->load->view("Login_advisor_view");
	}

	public function mobile(){
		// $this->load->view("Login_mobile_view");
		// $this->load->view("Login_advisor_view");
		redirect(site_url("login"));
		// redirect("http://leadlife.id");
	}

	public function privacypolicy(){
		// $this->load->view("Login_mobile_view");
		$this->load->view("Privacypolicy");
	}

	public function refreshCaptcha()
	{
		$options = array( "img_path" => "./captcha/",
						   "img_url" => base_url("captcha"),
						   "img_width" => '320',
						   'img_height' => '50',
						   'font_size' => 36,
						   'word_length' => 4,
						   'font_path' => "./dist/fonts/AvantGardeBookBT.ttf",
						   'expiration' => 7200);
		$cap = create_captcha($options);

		$this->session->set_userdata("captchaword", $cap['word']);
		return $cap['image'];
	}

	public function forgot(){
		$ref = $this->input->get("ref");
		$options = array( "img_path" => "./captcha/",
						   "img_url" => base_url("captcha"),
						   "img_width" => '320',
						   'img_height' => '56',
						   'font_size' => 36,
						   'word_length' => 4,
						   'font_path' => "./dist/fonts/AvantGardeBookBT.ttf",
						   'expiration' => 7200);
		$cap = create_captcha($options);
		$data['captcha'] = $cap['image'];
		$data['ref'] = $ref;

		$this->session->set_userdata("captchaword", $cap['word']);

		$this->load->view("Forgot_view", $data);
	}

	public function confirm_forgot(){
		$this->load->model("Login_model");
        $this->load->model("User_model");
		$username = $this->input->post("username");
		$captcha = $this->input->post("captcha");
		$data = array();

		if ($captcha == $this->session->userdata("captchaword"))
		{
			$user = $this->Login_model->getUserByUsernameAdvisor($username);

			if ($user != null) {
				
				if ($user->active == 1)
				{
					$newPass = $this->generate_random(8, "alnum");

					// Update New Password
					$dataToUpdate = array("password" => $this->encryption->encrypt($newPass));
					$this->User_model->update($dataToUpdate, $user->userID);

					$param = array("name" => $user->employee_name, 
								   "username" => $user->username,
								   "password" => $newPass,
								   "email" => "sdki_fpddk@dukcapil.kemendagri.go.id",
								   "app" => APP_NAME);

					$str = $this->html->openTemplate("dist/email/forgotpass.txt");
					$content = $this->html->compileHtmlParam($str, $param);
					$this->crawlSMTP($this->config->item("smtpUrl"), $this->config->item("from"),$this->config->item("fromName"), $user->Email, 'Forgot Password Connect Collaborate', $content);

					$data['captcha'] = $this->refreshCaptcha();
					$data["err"] = '<green>New password has been sent to '.$user->Email.'. Check it out!</green>';
					$this->load->view("Forgot_view",$data);
				} else{
					$data['captcha'] = $this->refreshCaptcha();
					$data["err"] = 'Your account is not active.';
					$this->load->view("Forgot_view",$data);
				}
			}
			else{
				$data['captcha'] = $this->refreshCaptcha();
				$data["err"] = 'Username is not registered.';
				$this->load->view("Forgot_view",$data);
			}
		} else {
			$data['captcha'] = $this->refreshCaptcha();
			$data["err"] = 'Wrong captcha input.';
			$this->load->view("Forgot_view",$data);
		}
	}

	public function confirm(){
		$this->load->model("Login_model");

		$username = $this->input->POST("username");
		$password = $this->input->post("password");
		$data = array();

		$req = $this->Login_model->check($username,$password);

		if ($req == true) {
			$user = $this->Login_model->getUserByUsername($username);
			if ($user->active == 1)
			{
				// if ($user->is_expired == 0 || (time() <= strtotime($user->expired_dt) && $user->is_expired == 1)) 
				// {
				$this->session->set_userdata("userID", $user->userID);
				$this->session->set_userdata("position", $user->Position);
				$this->session->set_userdata("username", $username);
				$this->session->set_userdata("photo", "");
				$this->session->set_userdata("name", $user->employee_name);
				$this->session->set_userdata("agent_code", $user->agent_code);
				// $this->session->set_userdata("businessID", $user->businessID);

				// Insert History
        		$histID = $this->insertHistory($this->session->userdata("userID"), "Login to Leadlife", $user->userID);

				redirect(site_url("Home"));
				// } else{
				// 	$data["err"] = 'Your account has been expired.';
				// 	$this->load->view("Login_view",$data);
				// }
			} else{
				$data["err"] = 'Your account is not active.';
				$this->load->view("Login_advisor_view",$data);
			}
		}
		else{
			$data["err"] = 'Wrong username or password.';
			$this->load->view("Login_advisor_view",$data);
		}
	}

	public function ajax_confirm(){
		$this->load->model("Login_model");

		$username = $this->input->POST("username");
		$password = $this->input->post("password");
		$data = array();

		$req = $this->Login_model->check($username,$password);

		if ($req == true) {
			$user = $this->Login_model->getUserByUsername($username);
			if ($user->active == 1)
			{
				// if ($user->is_expired == 0 || (time() <= strtotime($user->expired_dt) && $user->is_expired == 1)) 
				// {
				$this->session->set_userdata("userID", $user->userID);
				$this->session->set_userdata("position", $user->Position);
				$this->session->set_userdata("username", $username);
				$this->session->set_userdata("photo", "");
				$this->session->set_userdata("name", $user->employee_name);
				$this->session->set_userdata("agent_code", $user->agent_code);
				// $this->session->set_userdata("businessID", $user->businessID);
				// redirect(site_url("Home"));

				echo 0;
				// } else{
				// 	$data["err"] = 'Your account has been expired.';
				// 	$this->load->view("Login_view",$data);
				// }
			} else{
				// $data["err"] = 'Your account is not active.';
				// $this->load->view("Login_advisor_view",$data);
				echo 'Your account is not active.';
			}
		}
		else{
			// $data["err"] = 'Wrong username or password.';
			// $this->load->view("Login_advisor_view",$data);
			echo 'Wrong username or password.';
		}
	}

	// Facebook Sign In
	public function fblogin(){
		$redirect_uri = base_url('login/fbcallback');
	    $fb = new Facebook\Facebook([
	          'app_id' => '319785020824689',
	          'app_secret' => '2b968eae084c0129490e8c3cc3c1b4f3'
	        ]);

	   $helper = $fb->getRedirectLoginHelper();

	   $permissions = ['email','user_location','user_birthday','publish_actions']; 
	// For more permissions like user location etc you need to send your application for review

	   $loginUrl = $helper->getLoginUrl($redirect_uri, $permissions);

	   // echo $loginUrl;
	   header("location: ".$loginUrl);
	}

	function fbcallback(){
        $this->load->model("Login_model");
        $this->load->model("User_model");
        $this->load->model("Link_model");
        $this->load->model("Poin_model");
        $this->load->model("Referral_model");
        $this->load->model("Polis_model");
		$this->load->model("Checkfin_model");
		$this->load->model("Settings_model");

        $id = $this->input->post("id");
        $name = $this->input->post("name");
        $gender = $this->input->post("gender");
        $email = $this->input->post("email");
        $photoUrl = $this->input->post("photo");
    	$type = $this->input->post("type");
		$token = $this->input->post("ref");

		$settings = $this->Settings_model->get_all_settings();
		// Set Session
		$this->session->set_userdata("type", $type);
		$this->session->set_userdata("ref", $token);

		if ($type == "policyrvw") {
			$life_income = $this->input->post("life_income");
			$life_amt = $this->input->post("life_amt");
			$life_long = $this->input->post("life_long");
	        $crisis_cover = $this->input->post("crisis_cover");
	        $money = $this->input->post("money");
	        $crisis_long = $this->input->post("crisis_long");
	        $insurance_amount = $this->input->post("insurance_amount");
	        $health = $this->input->post("health");
	        $limit_harian = $this->input->post("limit_harian");
	        $coverage = $this->input->post("coverage");
	        $klaim = $this->input->post("klaim");

	        $biaya_hidup = $this->input->post("biaya_hidup");
	        $cicilan_rumah = $this->input->post("cicilan_rumah");
	        $cicilan_mobil = $this->input->post("cicilan_mobil");
	        $cicilan_gadget = $this->input->post("cicilan_gadget");
	        $cicilan_lainnya = $this->input->post("cicilan_lainnya");
	        $biaya_anak = $this->input->post("biaya_anak");
	        $biaya_ortu = $this->input->post("biaya_ortu");
	        $biaya_lainnya = $this->input->post("biaya_lainnya");
	        $dana_darurat = $this->input->post("dana_darurat");

	        $data = array(
	            "life_income" => $life_income,
	            "life_amt" => $life_amt,
	            "life_long" => $life_long,
	            "crisis_cover" => $crisis_cover,
	            "sum_insured" => str_replace(",","",$money),
	            "crisis_long" => $crisis_long,
	            "ideal_insured" => $insurance_amount,
	            "health_insurance" => $health,
	            "limit_harian" => str_replace(",", "", $limit_harian),
	            "coverage_hospital" => $coverage,
	            "exception_claim" => $klaim,
	            "biaya_hidup" => str_replace(",", "", $biaya_hidup),
	            "cicilan_rumah" => str_replace(",", "", $cicilan_rumah),
	            "cicilan_mobil" => str_replace(",", "", $cicilan_mobil),
	            "cicilan_gadget" => str_replace(",", "", $cicilan_gadget),
	            "cicilan_lainnya" => str_replace(",", "", $cicilan_lainnya),
	            "biaya_anak" => str_replace(",", "", $biaya_anak),
	            "biaya_ortu" => str_replace(",", "", $biaya_ortu),
	            "biaya_lainnya" => str_replace(",", "", $biaya_lainnya),
	            "dana_darurat" => str_replace(",", "", $dana_darurat),
	            "last_update" => date('Y-m-d H:i')
	        );

	        $json = json_encode($data);
	        $this->session->set_userdata("jsonpolis", $json);
    	} else if ($type == "checkfin") {
    		$name = $this->input->post("name");
    		$gender2 = $this->input->post("gender2");
	        $email = $this->input->post("email");
	        $address = $this->input->post("address");
	        $phone = $this->input->post("phone");
	        $dob = $this->input->post("dob");
	        $tanggungan = str_replace(".","",$this->input->post("tanggungan"));
	        $tanggungan2 = str_replace(".","",$this->input->post("tanggungan2"));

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

	        $data = array(
	            "nama_kontak" => $name,
	            "gender_kontak" => $gender2,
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

	        $json = json_encode($data);
	        $this->session->set_userdata("jsoncheckfin", $json);
	        $this->session->set_userdata("jsonDetail", $jsonDetail);
	        $this->session->set_userdata("jsonDetailRS", $jsonDetailRS);
	        $this->session->set_userdata("jsonDetailJiwa", $jsonDetailJiwa);
    	}


        $req = $this->Login_model->checkIDFB($id);
        $photo = "";
        if ($photoUrl != "") {
	        $photo = "img-".time().".jpg";
		    $this->fetchImageFromUrl($photoUrl, "./uploads/profile/".$photo);
		}
		if ($req != null) {
			$this->session->set_userdata("userID", $req->userID);
			$this->session->set_userdata("name", $req->employee_name);
			$this->session->set_userdata("username", $req->username);
			$this->session->set_userdata("email", $req->Email);
			$this->session->set_userdata("position", $req->Position);
			$this->session->set_userdata("photo", $req->Photo);
			$this->session->set_userdata("gender", $req->Sex);
			$this->session->set_userdata("phone", $req->Phone);
			$this->session->set_userdata("fb_key", $req->fb_key);
			$this->session->set_userdata("google_key", $req->google_key);
			$this->session->set_userdata("agent_code", $req->agent_code);

			// Insert History
        	$histID = $this->insertHistory($this->session->userdata("userID"), "Login to Leadlife via FB Account", $req->fb_key);

			// Get Referral Token
			$type = $this->session->userdata("type");
			$token = $this->session->userdata("ref");
			$link = $this->Link_model->get_referral_link($token);

			if ($link != null) {
				if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
	                $dataToInsert = array("userID" => $link->userID,
	                                      "refer_userID" => $req->userID,
	                                      "referral_type" => $type,
	                                      "referral_code" => $token,
	                                      "last_update" => date("Y-m-d H:i:s"));
	                $this->Referral_model->add($dataToInsert);

	                // Add points to partner and advisor
	                $partner = $this->User_model->get_one_user_by_id($link->userID);
	                if ($partner != null) {
		                $dataPoint = array("poin" => $partner->poin + $settings->referral_poin, "tmp_poin" => $partner->tmp_poin + $settings->referral_poin);
		                $this->User_model->update($dataPoint, $partner->userID);

		                // Add Poin Log
		                $dataHist = array("referral_code" => $token, "refer_userID" => $req->userID, "judul" => ($type == "checkfin") ? "Referral Financial Checkup" : "Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_poin, "userID" => $partner->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                $this->Poin_model->add($dataHist);

		                $advisor = $this->User_model->get_one_user_by_id($partner->advisorID);
		                if ($advisor != null) {
							$dataPoint = array("poin" => $advisor->poin + $settings->referral_advisor_poin, "tmp_poin" => $advisor->tmp_poin + $settings->referral_advisor_poin);
			                $this->User_model->update($dataPoint, $advisor->userID);

			                // Add Poin Log
			                $dataHist = array("referral_code" => $token, "refer_userID" => $req->userID, "judul" => ($type == "checkfin") ? "Bonus Referral Financial Checkup" : "Bonus Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_advisor_poin, "userID" => $advisor->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
			                $this->Poin_model->add($dataHist);
		                }          
	            	}
	            }

	            if ($type == "checkfin") {
	            	$dataList = json_decode($this->session->userdata("jsonDetail"));
			        $dataListRS = json_decode($this->session->userdata("jsonDetailRS"));
			        $dataListJiwa = json_decode($this->session->userdata("jsonDetailJiwa"));
			        $data = json_decode($this->session->userdata("jsoncheckfin"));
			        $data->userID = $req->userID;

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
			        echo $id;
	            }
	            else if ($type == "policyrvw") {
	            	$userID = $this->session->userdata("userID");
	            	$data = json_decode($this->session->userdata("jsonpolis"));

			        $id = $this->Polis_model->add_answer($data);
			        echo $id;
	            }
			} else
				echo 0;
		}
		else{
			$data = array(
				"username"=>$email,
				"Email"=>$email,
				"Sex"=>(strtolower($gender) == "male") ? "M" : "F",
				"fb_key"=>$id,
				"employee_name"=>$name,
				"Position" => POSITION_CLIENT,
				"Photo" => $photo,
				"poin" => 0,
				"active" => 1
				);

			// Generate Referral Code
			do {
				$ref_code = $this->generate_random(8, "alpha");
			} while ($this->User_model->get_user_by_referral($ref_code) != null);
			$data['referral_code'] = $ref_code;

			$userID = $this->Login_model->add($data);

			$this->session->set_userdata("userID", $userID);
			$this->session->set_userdata("username", $id);
			$this->session->set_userdata("position", POSITION_CLIENT);
			$this->session->set_userdata("photo", $photo);
			$this->session->set_userdata("email", $email);
			$this->session->set_userdata("name", $name);
			$this->session->set_userdata("gender", (strtolower($gender) == "male") ? "M" : "F");
			$this->session->set_userdata("fb_key", $id);
			$this->session->set_userdata("google_key", "");
			$this->session->set_userdata("agent_code", "");

			// Insert History
        	$histID = $this->insertHistory($this->session->userdata("userID"), "Login to Leadlife via FB Account", $id);

			// Get Referral Token
			$type = $this->session->userdata("type");
			$token = $this->session->userdata("ref");
			$link = $this->Link_model->get_referral_link($token);

			if ($link != null) {
				if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
	                $dataToInsert = array("userID" => $link->userID,
	                                      "refer_userID" => $userID,
	                                      "referral_type" => $type,
	                                      "referral_code" => $token,
	                                      "last_update" => date("Y-m-d H:i:s"));
	                $this->Referral_model->add($dataToInsert);

	                // Add points to partner and advisor
	                $partner = $this->User_model->get_one_user_by_id($link->userID);
	                if ($partner != null) {
		                $dataPoint = array("poin" => $partner->poin + $settings->referral_poin, "tmp_poin" => $partner->tmp_poin + $settings->referral_poin);
		                $this->User_model->update($dataPoint, $partner->userID);

		                // Add Poin Log
		                $dataHist = array("referral_code" => $token, "refer_userID" => $userID, "judul" => ($type == "checkfin") ? "Referral Financial Checkup" : "Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_poin, "userID" => $partner->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                $this->Poin_model->add($dataHist);

		                $advisor = $this->User_model->get_one_user_by_id($partner->advisorID);
		                if ($advisor != null) {
							$dataPoint = array("poin" => $advisor->poin + $settings->referral_advisor_poin, "tmp_poin" => $advisor->tmp_poin + $settings->referral_advisor_poin);
			                $this->User_model->update($dataPoint, $advisor->userID);

			                $dataHist = array("referral_code" => $token, "refer_userID" => $userID, "judul" => ($type == "checkfin") ? "Bonus Referral Financial Checkup" : "Bonus Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_advisor_poin, "userID" => $advisor->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                	$this->Poin_model->add($dataHist);
		                }          
	            	}
	            }

	            if ($type == "checkfin") {
	            	$dataList = json_decode($this->session->userdata("jsonDetail"));
			        $dataListRS = json_decode($this->session->userdata("jsonDetailRS"));
			        $dataListJiwa = json_decode($this->session->userdata("jsonDetailJiwa"));
			        $data = json_decode($this->session->userdata("jsoncheckfin"));
			        $data["userID"] = $userID;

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
			        echo $id;
	            }
	            else if ($type == "policyrvw") {
	            	$userID = $this->session->userdata("userID");
	            	$data = json_decode($this->session->userdata("jsonpolis"));

			        $id = $this->Polis_model->add_answer($data);
			        echo $id;
	            }
			} else
				echo 0;
		}
        
        
    }

	// Google Sign In
	public function prelogin() {
		// Get Parameter
    	$type = $this->input->post("type");
		$token = $this->input->post("ref");

		// Set Session
		$this->session->set_userdata("type", $type);
		$this->session->set_userdata("ref", $token);

		// echo $type." ".$token;

		if ($type == "policyrvw") {
			$life_income = $this->input->post("life_income");
			$life_amt = $this->input->post("life_amt");
			$life_long = $this->input->post("life_long");
	        $crisis_cover = $this->input->post("crisis_cover");
	        $money = $this->input->post("money");
	        $crisis_long = $this->input->post("crisis_long");
	        $insurance_amount = $this->input->post("insurance_amount");
	        $health = $this->input->post("health");
	        $limit_harian = $this->input->post("limit_harian");
	        $coverage = $this->input->post("coverage");
	        $klaim = $this->input->post("klaim");

	        $biaya_hidup = $this->input->post("biaya_hidup");
	        $cicilan_rumah = $this->input->post("cicilan_rumah");
	        $cicilan_mobil = $this->input->post("cicilan_mobil");
	        $cicilan_gadget = $this->input->post("cicilan_gadget");
	        $cicilan_lainnya = $this->input->post("cicilan_lainnya");
	        $biaya_anak = $this->input->post("biaya_anak");
	        $biaya_ortu = $this->input->post("biaya_ortu");
	        $biaya_lainnya = $this->input->post("biaya_lainnya");
	        $dana_darurat = $this->input->post("dana_darurat");

	        $data = array(
	            "life_income" => $life_income,
	            "life_amt" => $life_amt,
	            "life_long" => $life_long,
	            "crisis_cover" => $crisis_cover,
	            "sum_insured" => str_replace(",","",$money),
	            "crisis_long" => $crisis_long,
	            "ideal_insured" => $insurance_amount,
	            "health_insurance" => $health,
	            "limit_harian" => str_replace(",", "", $limit_harian),
	            "coverage_hospital" => $coverage,
	            "exception_claim" => $klaim,
	            "biaya_hidup" => str_replace(",", "", $biaya_hidup),
	            "cicilan_rumah" => str_replace(",", "", $cicilan_rumah),
	            "cicilan_mobil" => str_replace(",", "", $cicilan_mobil),
	            "cicilan_gadget" => str_replace(",", "", $cicilan_gadget),
	            "cicilan_lainnya" => str_replace(",", "", $cicilan_lainnya),
	            "biaya_anak" => str_replace(",", "", $biaya_anak),
	            "biaya_ortu" => str_replace(",", "", $biaya_ortu),
	            "biaya_lainnya" => str_replace(",", "", $biaya_lainnya),
	            "dana_darurat" => str_replace(",", "", $dana_darurat),
	            "dana_darurat" => $dana_darurat,
	            "last_update" => date('Y-m-d H:i')
	        );

	        $json = json_encode($data);
	        $this->session->set_userdata("jsonpolis", $json);
    	} else if ($type == "checkfin") {
    		$name = $this->input->post("name");
    		$gender = $this->input->post("gender");
	        $email = $this->input->post("email");
	        $address = $this->input->post("address");
	        $phone = $this->input->post("phone");
	        $dob = $this->input->post("dob");
	        $tanggungan = str_replace(".","",$this->input->post("tanggungan"));
	        $tanggungan2 = str_replace(".","",$this->input->post("tanggungan2"));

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

	        $data = array(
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
	            "last_update" => date('Y-m-d H:i')
	        );

	        $json = json_encode($data);
	        $this->session->set_userdata("jsoncheckfin", $json);
	        $this->session->set_userdata("jsonDetail", $jsonDetail);
	        $this->session->set_userdata("jsonDetailRS", $jsonDetailRS);
	        $this->session->set_userdata("jsonDetailJiwa", $jsonDetailJiwa);
    	}

    	echo 0;
	}

	public function glogin()
    {
        // Fill CLIENT ID, CLIENT SECRET ID, REDIRECT URI from Google Developer Console
        $client_id = $this->config->item("google_client_id");
        $client_secret = $this->config->item("google_client_secret");
        $redirect_uri = base_url('login/gcallback');

        //Create Client Request to access Google API
        $client = new Google_Client();
        $client->setApplicationName("Connect Collaborate");
        $client->setClientId($client_id);
        $client->setClientSecret($client_secret);
        $client->setRedirectUri($redirect_uri);
        $client->addScope("email");
        $client->addScope("profile");

        //Send Client Request
        $objOAuthService = new Google_Service_Oauth2($client);
        
        $authUrl = $client->createAuthUrl();
        
        header('Location: '.$authUrl);
    }

    public function gcallback()
    { 
		$this->load->model("Login_model");
		$this->load->model("User_model");
		$this->load->model("Link_model");
		$this->load->model("Poin_model");
		$this->load->model("Polis_model");
		$this->load->model("Checkfin_model");
		$this->load->model("Referral_model");
		$this->load->model("Settings_model");
		$settings = $this->Settings_model->get_all_settings();
        // Fill CLIENT ID, CLIENT SECRET ID, REDIRECT URI from Google Developer Console
	    $client_id = $this->config->item("google_client_id");
        $client_secret = $this->config->item("google_client_secret");
	    $redirect_uri = base_url('login/gcallback');

	    //Create Client Request to access Google API
	    $client = new Google_Client();
	    $client->setApplicationName("Connect Collaborate");
	    $client->setClientId($client_id);
	    $client->setClientSecret($client_secret);
	    $client->setRedirectUri($redirect_uri);
	    $client->addScope("email");
	    $client->addScope("profile");

	    //Send Client Request
	    $service = new Google_Service_Oauth2($client);

	    $client->authenticate($_GET['code']);
	    $_SESSION['access_token'] = $client->getAccessToken();
	    
	    // User information retrieval starts..............................

	    $user = $service->userinfo->get(); //get user info 
	    // print_r($user);


	    // echo "</br> User ID :".$user->id; 
	    // echo "</br> User Name :".$user->name;
	    // echo "</br> Gender :".$user->gender;
	    // echo "</br> User Email :".$user->email;
	    // echo "</br> User Link :".$user->link;    
	    // echo "</br><img src='$user->picture' height='200' width='200' > ";
	    $photo = "";
	    if ($user->picture != "") {
		    $photo = "img-".time().".jpg";
		    $this->fetchImageFromUrl($user->picture, "./uploads/profile/".$photo);
		}
		$req = $this->Login_model->checkIDGoogle($user->id);

		if ($req != null) {
			$this->session->set_userdata("userID", $req->userID);
			$this->session->set_userdata("name", $req->employee_name);
			$this->session->set_userdata("username", $req->username);
			$this->session->set_userdata("email", $req->Email);
			$this->session->set_userdata("position", $req->Position);
			$this->session->set_userdata("photo", $req->Photo);
			$this->session->set_userdata("gender", $req->Sex);
			$this->session->set_userdata("phone", $req->Phone);
			$this->session->set_userdata("fb_key", $req->fb_key);
			$this->session->set_userdata("google_key", $req->google_key);
			$this->session->set_userdata("agent_code", $req->agent_code);

			// Insert History
        	$histID = $this->insertHistory($this->session->userdata("userID"), "Login to Leadlife via Google Account", $req->google_key);


			// Get Referral Token
			$type = $this->session->userdata("type");
			$token = $this->session->userdata("ref");
			$link = $this->Link_model->get_referral_link($token);

			// echo "P : ".$type." ".$token;

			if ($link != null) {
				if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
	                $dataToInsert = array("userID" => $link->userID,
	                                      "refer_userID" => $req->userID,
	                                      "referral_type" => $type,
	                                      "referral_code" => $token,
	                                      "last_update" => date("Y-m-d H:i:s"));
	                $this->Referral_model->add($dataToInsert);

	                // Add points to partner and advisor
	                $partner = $this->User_model->get_one_user_by_id($link->userID);
	                if ($partner != null) {
		                $dataPoint = array("poin" => $partner->poin + $settings->referral_poin, "tmp_poin" => $partner->tmp_poin + $settings->referral_poin);
		                $this->User_model->update($dataPoint, $partner->userID);

		                $dataHist = array("referral_code" => $token, "refer_userID" => $req->userID, "judul" => ($type == "checkfin") ? "Referral Financial Checkup" : "Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_poin, "userID" => $partner->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                $this->Poin_model->add($dataHist);

		                $advisor = $this->User_model->get_one_user_by_id($partner->advisorID);
		                if ($advisor != null) {
							$dataPoint = array("poin" => $advisor->poin + $settings->referral_advisor_poin, "tmp_poin" => $advisor->tmp_poin + $settings->referral_advisor_poin);
			                $this->User_model->update($dataPoint, $advisor->userID);

			                $dataHist = array("referral_code" => $token, "refer_userID" => $req->userID, "judul" => ($type == "checkfin") ? "Bonus Referral Financial Checkup" : "Bonus Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_advisor_poin, "userID" => $advisor->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                	$this->Poin_model->add($dataHist);
		                }          
	            	}
	            }
	            if ($type == "checkfin") {
	            	$dataList = json_decode($this->session->userdata("jsonDetail"));
			        $dataListRS = json_decode($this->session->userdata("jsonDetailRS"));
			        $dataListJiwa = json_decode($this->session->userdata("jsonDetailJiwa"));
			        $data = json_decode($this->session->userdata("jsoncheckfin"));
			        $data->userID = $req->userID;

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
	            	redirect(site_url("Checkfin/result?id=".$id));
	            }
	            else if ($type == "policyrvw") {
	            	$data = json_decode($this->session->userdata("jsonpolis"));
	            	$data->userID = $req->userID;

			        $id = $this->Polis_model->add_answer($data);
	            	redirect(site_url("Polis/result?id=".$id));
	            }
			} 
			else
				redirect(site_url("Home"));
		}
		else{
			$data = array(
				"username"=>$user->email,
				"Email"=>$user->email,
				"Sex"=>(strtolower($user->gender) == "male" || $user->gender == "") ? "M" : "F",
				"Position" => POSITION_CLIENT,
				"google_key"=>$user->id,
				"employee_name"=>$user->name,
				"Photo" => $photo,
				"poin" => 0,
				"active" => 1
				);

			// Generate Referral Code
			do {
				$ref_code = $this->generate_random(8, "alpha");
			} while ($this->User_model->get_user_by_referral($ref_code) != null);
			$data['referral_code'] = $ref_code;

			$userID = $this->Login_model->add($data);

			$this->session->set_userdata("userID", $userID);
			$this->session->set_userdata("username", $user->email);
			$this->session->set_userdata("position", POSITION_CLIENT);
			$this->session->set_userdata("photo", $photo);
			$this->session->set_userdata("email", $user->email);
			$this->session->set_userdata("name", $user->name);
			$this->session->set_userdata("gender", (strtolower($user->gender) == "male" || $user->gender == "") ? "M" : "F");
			$this->session->set_userdata("fb_key", "");
			$this->session->set_userdata("google_key", $user->id);
			$this->session->set_userdata("agent_code", $user->agent_code);

			// Insert History
        	$histID = $this->insertHistory($this->session->userdata("userID"), "Login to Leadlife via Google Account", $user->id);

			// Get Referral Token
			$type = $this->session->userdata("type");
			$token = $this->session->userdata("ref");
			$link = $this->Link_model->get_referral_link($token);

			if ($link != null) {
				if ($this->Referral_model->get_referral_by_code_user($token, $link->userID) == null) {
	                $dataToInsert = array("userID" => $link->userID,
	                                      "refer_userID" => $userID,
	                                      "referral_type" => $type,
	                                      "referral_code" => $token,
	                                      "last_update" => date("Y-m-d H:i:s"));
	                $this->Referral_model->add($dataToInsert);

	                // Add points to partner and advisor
	                $partner = $this->User_model->get_one_user_by_id($link->userID);
	                if ($partner != null) {
		                $dataPoint = array("poin" => $partner->poin + $settings->referral_poin, "tmp_poin" => $partner->tmp_poin + $settings->referral_poin);
		                $this->User_model->update($dataPoint, $partner->userID);

		                $dataHist = array("referral_code" => $token, "refer_userID" => $userID, "judul" => ($type == "checkfin") ? "Referral Financial Checkup" : "Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_poin, "userID" => $partner->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                $this->Poin_model->add($dataHist);

		                $advisor = $this->User_model->get_one_user_by_id($partner->advisorID);
		                if ($advisor != null) {
							$dataPoint = array("poin" => $advisor->poin + $settings->referral_advisor_poin, "tmp_poin" => $advisor->tmp_poin + $settings->referral_advisor_poin);
			                $this->User_model->update($dataPoint, $advisor->userID);

			                $dataHist = array("referral_code" => $token, "refer_userID" => $userID, "judul" => ($type == "checkfin") ? "Bonus Referral Financial Checkup" : "Bonus Referral Review Polis", "ref_type" => $type, "poin" => $settings->referral_advisor_poin, "userID" => $advisor->userID, "stats" => "A", "last_update" => date("Y-m-d H:i:s"));
		                	$this->Poin_model->add($dataHist);
		                }          
	            	}
	            }
	            if ($type == "checkfin") {
	            	$dataList = json_decode($this->session->userdata("jsonDetail"));
			        $dataListRS = json_decode($this->session->userdata("jsonDetailRS"));
			        $dataListJiwa = json_decode($this->session->userdata("jsonDetailJiwa"));
			        $data = json_decode($this->session->userdata("jsoncheckfin"));
			        $data->userID = $userID;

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
	            	redirect(site_url("Checkfin/result?id=".$id));
	            }
	            else if ($type == "policyrvw") {
	            	$data = json_decode($this->session->userdata("jsonpolis"));
	            	$data->userID = $userID;

			        $id = $this->Polis_model->add_answer($data);
	            	redirect(site_url("Polis/result?id=".$id));
	            }
			} else
				redirect(site_url("Home"));
		}
    }

	/**
	 * Localhost-only dev role switcher to test Partner/Client/Advisor sessions locally
	 * without Google/Facebook OAuth. Hard-blocked (404) outside localhost development.
	 */
	public function dev_login() {
		$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
		$addr = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
		$isLocal = (defined('ENVIRONMENT') && ENVIRONMENT === 'development')
			&& in_array($addr, array('127.0.0.1', '::1'), true)
			&& (strpos($host, '127.0.0.1') === 0 || strpos($host, 'localhost') === 0);
		if (!$isLocal) {
			show_404();
			return;
		}

		$role = strtolower(trim((string) ($this->input->get('role') ?? 'partner')));
		$uid  = (int) ($this->input->get('user_id') ?? 0);

		if ($uid > 0) {
			$req = $this->db->where('userID', $uid)->where('active', 1)->limit(1)->get('user_web')->row();
		} else {
			if ($role === 'advisor') {
				$req = $this->db->where('Position', POSITION_ADVISOR)->where('active', 1)->order_by('userID', 'ASC')->limit(1)->get('user_web')->row();
			} elseif ($role === 'client') {
				$req = $this->db->where('Position', POSITION_CLIENT)->where('active', 1)->order_by('userID', 'ASC')->limit(1)->get('user_web')->row();
			} else {
				$req = $this->db->where('Position', POSITION_PARTNER)->where('active', 1)->order_by('poin', 'DESC')->limit(1)->get('user_web')->row();
			}
		}

		if (!$req) {
			show_error('No active local user found for role: ' . htmlspecialchars($role, ENT_QUOTES, 'UTF-8'), 404);
			return;
		}

		$this->session->set_userdata("userID", $req->userID);
		$this->session->set_userdata("name", $req->employee_name);
		$this->session->set_userdata("username", $req->username);
		$this->session->set_userdata("email", $req->Email);
		$this->session->set_userdata("position", $req->Position);
		$this->session->set_userdata("photo", $req->Photo);
		$this->session->set_userdata("gender", $req->Sex);
		$this->session->set_userdata("phone", $req->Phone);
		$this->session->set_userdata("fb_key", $req->fb_key);
		$this->session->set_userdata("google_key", $req->google_key);
		$this->session->set_userdata("agent_code", $req->agent_code);

		redirect(site_url("Home"));
	}

}