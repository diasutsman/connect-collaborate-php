<?php
require_once "Custom_CI_Controller.php";
/**
* 
*/
class User extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper('form');

		if ($this->session->userdata("position") != POSITION_ADMIN) {
			show_404();
		}
	}

	public function index(){
		$this->load->model("User_model");
		// $this->load->model("Classroom_model");
		$data = array();

		if ($this->input->post("action")==null) {
			$req = 1;	
		} else {
			$req = $this->input->post("action");
		}

		$data["req"] = $req;
		$data["view_user"] = $this->User_model->get_all_req_user($req);
		$data['destinations'] = $this->Classroom_model->get_all_active_classroom();


		$this->load->view("User_view",$data);
	}

	// public function resetpass_nip()
	// {
	// 	$this->load->model("User_model");
	// 	$users = $this->User_model->get_all_user();

	// 	foreach ($users as $u) {
	// 		if (is_numeric($u->username) && $u->username == '196506201992031002')
	// 		{
	// 			$password = substr($u->username, -8);
	// 			$data = array(
	// 				"password"=>sha1($password)
	// 			);

	// 			$this->User_model->update($data,$u->userID);
	// 		}
	// 	}
	// 	echo 0;
	// }			

	public function Delete(){
		$this->load->model("User_model");
		$req = $this->input->get("d");
		$this->User_model->delete_user($req);

		// redirect(site_url("User"));
	}

	public function remove_all(){
		$this->load->model("User_model");
		$req = $this->input->post("d");
		$arr = explode(",", $req);
		$this->User_model->delete_user_in($arr);

		echo 0;
	}

	public function Update(){
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$data = array();

		$req = $this->input->get("d");
		$data["req"] = $this->input->get("d");
		$data["viewUser"] = $this->User_model->get_all_user_update($req);
		$data['class'] = $this->Classroom_model->get_all_active_classroom();

		$this->load->view("Add_view_user",$data);
	}

	public function ExportFiles()
	{
		$this->load->model("Response_model");

		// Get Parameter
		$classID = $this->input->get("class");
		
		// Create Directory
		$zipnm = "zip_".time();
		if (!is_dir("./uploads/".$zipnm))
		{
			mkdir("./uploads/".$zipnm, 0777, true);
		}
		

		$responses = $this->Response_model->get_all_attachment_response2($classID);
		copy("./uploads/answer/empty.txt", "./uploads/".$zipnm."/empty.txt");
		foreach ($responses as $r) {
			if (!is_dir("./uploads/".$zipnm."/".$r->employee_name))
			{
				mkdir("./uploads/".$zipnm."/".$r->employee_name, 0777, true);
			}
			if (file_exists("./uploads/answer/".$r->answers)) {
				copy("./uploads/answer/".$r->answers, "./uploads/".$zipnm."/".$r->employee_name."/".$r->employee_name."-".$r->answers);
			}
		}

		// Get real path for our folder
		$rootPath = realpath('./uploads/'.$zipnm);

		// Initialize archive object
		$zip = new ZipArchive();
		$zip->open("./uploads/".$zipnm.'.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE);

		// Create recursive directory iterator
		/** @var SplFileInfo[] $files */
		$files = new RecursiveIteratorIterator(
		    new RecursiveDirectoryIterator($rootPath),
		    RecursiveIteratorIterator::LEAVES_ONLY
		);

		// if (sizeof($files) > 0)
		// {
		foreach ($files as $name => $file)
		{
		    // Skip directories (they would be added automatically)
		    if (!$file->isDir())
		    {
		        // Get real and relative path for current file
		        $filePath = $file->getRealPath();
		        $relativePath = substr($filePath, strlen($rootPath) + 1);

		        // Add current file to archive
		        $zip->addFile($filePath, $relativePath);
		    }
		}
		// }
		// else
			// $zip->addEmptyDir('.');

		// Zip archive will be created only after closing object
		$zip->close();

		redirect("./uploads/".$zipnm.".zip");
	}

	public function add_user_view(){
		$this->load->model("Classroom_model");
		
		// Retrieve Data
		$data = array();

		$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")
						->row()->value;
		$incrmt = $value++;
		$data['username'] = "peserta_".$incrmt;
		$data['class'] = $this->Classroom_model->get_all_active_classroom();

		$this->load->view("Add_view_user", $data);
	}
	public function add_user(){
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		//$userID = $this->input->post("userID");
		$nameUser = $this->input->post("nameUser");
		$username = $this->input->post("username");
		$password = $this->input->post("password");
		$gender = $this->input->post("gender");
		$birthDt = $this->input->post("birthDt");
		$nip = $this->input->post("nip");
		$jabatan = $this->input->post("jabatan");
		$unker = $this->input->post("unker");
		$classID = $this->input->post("classID");
		$superviseID = $this->input->post("superviseID");
		$email = $this->input->post("email");
		$phone = $this->input->post("phone");
		// $gender = $this->input->post("gender");
		$position = $this->input->post("position");
		$active = $this->input->post("active");
		// $isExpired = $this->input->post("isExpired");
		// $expiredDt = $this->input->post("expiredDt");

		$msg= "";
		if ($nameUser == "") {
			$msg = "Harap mengisi nama terlebih dahulu.";
		}
		elseif ($username == "") {
			$msg = "Harap mengisi username";
		}
		elseif ($password == "" || strlen($password) < 7 ) {
			$msg = "Harap mengisi password dengan panjang lebih dari 6.";
		}

		if ($msg != "") {
			$data = array("err" => $msg);

			$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")->row()->value;
			$incrmt = $value++;
			$data['username'] = "peserta_".$incrmt;
			$data['class'] = $this->Classroom_model->get_all_active_classroom();
			$this->load->view("Add_view_user", $data);
		}
		else{

			// $incrmt += 1;

			// if (strlen($incrmt)==1) {
			// 	$incrmt = '000000'.$incrmt;
			// }
			// else if (strlen($incrmt)==2) {
			// 	$incrmt = '00000'.$incrmt;
			// }
			// else if (strlen($incrmt)==3) {
			// 	$incrmt = '0000'.$incrmt;
			// }
			// else if (strlen($incrmt)==4) {
			// 	$incrmt = '000'.$incrmt;
			// }
			// else if (strlen($incrmt)==5) {
			// 	$incrmt = '00'.$incrmt;
			// }
			// else if (strlen($incrmt)==6) {
			// 	$incrmt = '0'.$incrmt;
			// }
			// else{
			// }

			// $userID = $code.$incrmt;

			$data = array(
				"username"=>$username,
				"password"=>$this->encrypt->encode($password),
				"employee_name"=>$nameUser,
				"Position"=>$position,
				"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
				"gender"=>$gender,
				"nip"=>$nip,
				"jabatan"=>$jabatan,
				"unker"=>$unker,
				"email" => $email,
				"phone" => $phone,
				"classID" => $classID,
				"superviseID" => ($superviseID == "" || $superviseID == null) ? null : implode(",",$superviseID),
				"active" => (!isset($active)) ? 0 : $active,
				"last_update" => date('Y-m-d H:i')
				);

			$userID = $this->User_model->add($data);

			// Enroll to Class
			if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $userID))
			{
				$data = array("userID" => $userID,
							  "classID" => $classID,
							  "joinDt" => date('Y-m-d H:i'),
							  "active" => 1);
				$this->Classroom_model->enroll_users($data);
			}
			
			redirect(site_url("User"));
		}
	}

	public function update_user(){
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$userID = $this->input->post("userID");
		$nameUser = $this->input->post("nameUser");
		$gender = $this->input->post("gender");
		$birthDt = $this->input->post("birthDt");
		$nip = $this->input->post("nip");
		$jabatan = $this->input->post("jabatan");
		$unker = $this->input->post("unker");
		$email = $this->input->post("email");
		$phone = $this->input->post("phone");
		$username = $this->input->post("username");
		$password = $this->encrypt->encode($this->input->post("password"));
		$classID = $this->input->post("classID");
		$superviseID = $this->input->post("superviseID");
		// $ktpNo = $this->input->post("ktpNo");
		// $gender = $this->input->post("gender");
		$position = $this->input->post("position");
		$active = $this->input->post("active");
		// $isExpired = $this->input->post("isExpired");
		// $expiredDt = $this->input->post("expiredDt");

		$data = array(
				"username"=>$username,
				"employee_name"=>$nameUser,
				"Position"=>$position,
				"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
				"gender"=>$gender,
				"nip"=>$nip,
				"jabatan"=>$jabatan,
				"unker"=>$unker,
				"email"=>$email,
				"phone"=>$phone,
				"classID" => $classID,
				"superviseID" => ($superviseID == "" || $superviseID == null) ? null : implode(",",$superviseID),
				"active" => (!isset($active)) ? 0 : $active,
				"last_update" => date('Y-m-d H:i')
				);

		$this->User_model->update($data,$userID);

		// Enroll to Class
		if (!$this->Classroom_model->check_enroll_user_by_userID($classID, $userID))
		{
			$data = array("userID" => $userID,
						  "classID" => $classID,
						  "joinDt" => date('Y-m-d H:i'),
						  "active" => 1);
			$this->Classroom_model->enroll_users($data);
		}
			
		redirect(site_url("User"));
	}

	public function chg_pass() {
		$userID = $this->input->get("d");
		$data = array("userID" => $userID);
		$this->load->view("Change_pass_user", $data);
	}

	public function submitpass() {
        $this->load->model("User_model");

        // Get Parameter
        $userID = $this->input->post("userID");
        $newpass = $this->input->post("newpass");
        $confirm = $this->input->post("confirm");

        $data = array();
        $err = "";
        if ($newpass == "") {
            $err = "New password must be filled !";
        } else if ($confirm == "") {
            $err = "Confirmation must be filled !";
        } else if ($newpass != $confirm) {
            $err = "New password and confirmation do not match";
        } else {
            $col = array("password" => $this->encrypt->encode($newpass));
            $this->User_model->update($col, $userID);
            redirect(site_url("User"));
        }
        if ($err != "") {
            $data["err"] = $err;
            $data["userID"] = $userID;
            $this->load->view("Change_pass_user", $data);
        }
    }

    public function upload() 
    {
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->library("PHPExcel/Classes/PHPExcel");

		// Get Parameter
		// $tahun = $this->input->post("tahun");

		// Upload File
		$config["upload_path"] = "./uploads/import";
		$config["file_name"] = md5(time()).".xlsx";
		$config["allowed_types"] = "xlsx";
		$config["max_size"] = 3 * 1024;
		$this->load->library("upload", $config);


		if (!$this->upload->do_upload("fnImport")) {
			//$error = array("error" => $this->upload->display_errors());
			echo $this->upload->display_errors();
		} else {
			try{
				$reader = PHPExcel_IOFactory::createReader('Excel2007');
				$phpexcel = $reader->load($config["upload_path"]."/".$config["file_name"]);
			} catch(Zend_Exception $e) {
				echo $e->getMessage();
			}

			$sheet = $phpexcel->getSheet(0);
			$highestRow = $sheet->getHighestRow();
			$highestColumn = $sheet->getHighestColumn();
			$success = 0;
			for ($row = 2; $row <= $highestRow; $row++) 
			{
				$username = trim($sheet->getCell("A".$row)->getValue());
				$password = $sheet->getCell("B".$row)->getValue();
				$nama = trim($sheet->getCell("C".$row)->getValue());
				$position = trim($sheet->getCell("D".$row)->getValue());
				$gender = trim($sheet->getCell("E".$row)->getValue());
				$birthDt = trim($sheet->getCell("F".$row)->getValue());
				$nip = trim($sheet->getCell("G".$row)->getValue());
				$jabatan = trim($sheet->getCell("H".$row)->getValue());
				$unker = trim($sheet->getCell("I".$row)->getValue());
				$email = trim($sheet->getCell("J".$row)->getValue());
				$phone = trim($sheet->getCell("K".$row)->getValue());
				$classNm = trim($sheet->getCell("L".$row)->getValue());
				$dates = date("Y-m-d h:i:s");

				$value = $this->db->query("SELECT `userID` as value FROM `user_web` ORDER BY `userID` DESC LIMIT 1")
						->row()->value;

				$class = $this->db->query("SELECT * FROM `classroom` WHERE classNm = '".$classNm."'")
						->row();

				$incrmt = $value++;
				$username = ($username == "") ? "peserta_".$incrmt : $username;
				$password = ($password == "") ? "12345678" : $password;
				if ($username != "")
				{
					$user = $this->User_model->get_user_by_username($username);
					if ($user == null)
					{
						$dataToInsert = array(
										"username"=>$username,
										"password"=>$this->encrypt->encode($password),
										"employee_name"=>$nama,
										"Position"=>$position,
										"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
										"gender"=>$gender,
										"nip"=>$nip,
										"jabatan"=>$jabatan,
										"unker"=>$unker,
										"email"=>$email,
										"phone"=>$phone,
										"classID" => ($class == null) ? $class : $class->classID,
										"active" => 1,
										"last_update" => date('Y-m-d H:i')
									);
						$userID = $this->User_model->add($dataToInsert);

						// Enroll to Class
						if ($class != null)
						{
							if (!$this->Classroom_model->check_enroll_user_by_userID($class->classID, $userID))
							{
								$data = array("userID" => $userID,
											  "classID" => $class->classID,
											  "joinDt" => date('Y-m-d H:i'),
											  "active" => 1);
								$this->Classroom_model->enroll_users($data);
							}
						}

						// $success++;
					} else {
						$data = array(
								"password"=>$this->encrypt->encode($password),
								"employee_name"=>$nama,
								"Position"=>$position,
								"birthDt" => ($birthDt == "") ? null : date('Y-m-d', strtotime($birthDt)),
								"gender"=>$gender,
								"nip"=>$nip,
								"jabatan"=>$jabatan,
								"unker"=>$unker,
								"email"=>$email,
								"phone"=>$phone,
								"classID" => ($class == null) ? $class : $class->classID,
								"last_update" => date('Y-m-d H:i')
								);

						$this->User_model->update_by_username($data,$username);

						// Enroll to Class
						if ($class != null)
						{
							if (!$this->Classroom_model->check_enroll_user_by_userID($class->classID, $user->userID))
							{
								$data = array("userID" => $user->userID,
											  "classID" => $class->classID,
											  "joinDt" => date('Y-m-d H:i'),
											  "active" => 1);
								$this->Classroom_model->enroll_users($data);
							}
						}
					}
				}
			}
			// echo $success;
			redirect(site_url("User"));
		}		
	}

	public function ExportPeserta()
	{
		$this->load->model("User_model");
		$this->load->model("Classroom_model");
		$this->load->library('pdf');

		// Get Parameter
		$classID = $this->input->get("class");
		$class = $this->Classroom_model->get_classroom_by_id($classID);

		$data = array();
		$data["view_user"] = $this->User_model->get_all_user_by_class($classID);
		$data['classNm'] = $class->classNm;

		// Print PDF
	    $this->pdf->setPaper('A4', 'landscape');
	    $this->pdf->filename = "laporan-peserta-".$class->classNm.".pdf";
	    $this->pdf->load_view('Pdf_user_report', $data);
	}

	public function ExportAssessor()
	{
		$this->load->model("User_model");
		$this->load->library('pdf');

		$data = array();
		$data["view_user"] = $this->User_model->get_all_active_user();

		// Print PDF
	    $this->pdf->setPaper('A4', 'portrait');
	    $this->pdf->filename = "laporan-assessor.pdf";
	    $this->pdf->load_view('Pdf_assessor_report', $data);
	}

	public function ExportAdmin()
	{
		$this->load->model("User_model");
		$this->load->library('pdf');

		$data = array();
		$data["view_user"] = $this->User_model->get_all_active_user();

		// Print PDF
	    $this->pdf->setPaper('A4', 'portrait');
	    $this->pdf->filename = "laporan-admin.pdf";
	    $this->pdf->load_view('Pdf_admin_report', $data);
	}
}