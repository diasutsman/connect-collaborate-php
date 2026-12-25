<?php
require_once "Custom_CI_Controller.php";

/**
* 
*/
class Settings extends Custom_CI_Controller
{
	
	function __construct()
	{
		parent::__construct(); 
		$this->load->helper("form");

		if ($this->session->userdata("settingsAuth") == "N" ) {
			show_404();
		}
	}

	public function index(){
		$this->load->model("Settings_model");
		
		$data = array();
		$data['key'] = $this->Settings_model->get_all_settings();
		$data['view_setting'] = $this->Settings_model->get_all_settings();
		$data['periodeList'] = $this->Settings_model->getPeriode();

		$this->load->view("Settings_view",$data);
	}

	public function periode(){
		$this->load->model("Settings_model");
		$data = array();

		$data['periodeList'] = $this->Settings_model->getPeriode();


		$this->load->view("Periode_view",$data);
	}

	public function add_periode_view(){
		$this->load->view("Add_view_periode");
	}

	public function save_periode(){
		$this->load->model("Settings_model");

		$label = $this->input->post("periode_name");
		$db_datasource = $this->input->post("datasource");
		$db_database = $this->input->post("db_database");
		$db_host = $this->input->post("db_host");
		$db_user = $this->input->post("db_user");
		$db_password = $this->input->post("db_password");

		$data = array(
			"label"=>$label,
			"db_datasource"=>$db_datasource,
			"db_database"=> $db_database,
			"db_host"=>$db_host,
			"db_login" => $db_user,
			"db_password" => $db_password
		);

		$this->Settings_model->add_periode($data);

		$this->Settings_model->create_new_db($db_database, $db_host, $db_user, $db_password);

		redirect(site_url("Settings/periode"));
	}

	public function Update_periode_view(){
		$this->load->model("Settings_model");

		$data = array();

		$req = $this->input->get("d");
		$data["req"] = $this->input->get("d");

		$data["viewPeriode"] = $this->Settings_model->get_all_periode_by_id($req);

		$this->load->view("Add_view_periode",$data);
	}

	public function update_save_periode(){
		$this->load->model("Settings_model");

		$id = $this->input->post("periodeID");
		$label = $this->input->post("periode_name");
		$db_datasource = $this->input->post("datasource");
		$db_database = $this->input->post("db_database");
		$db_host = $this->input->post("db_host");
		$db_user = $this->input->post("db_user");
		$db_password = $this->input->post("db_password");

		$data = array(
			"label"=>$label,
			"db_datasource"=>$db_datasource,
			"db_database"=> $db_database,
			"db_host"=>$db_host,
			"db_login" => $db_user,
			"db_password" => $db_password
		);

		$this->Settings_model->update_save_periode($data, $id);

		redirect(site_url("Settings/periode"));
	}

	public function update_type(){
		$this->load->model("Settings_model");

		$id = $this->input->post("id");
		$name = $this->input->post("name");
		$email = $this->input->post("email");
		$address = $this->input->post("address");
		$fy_start = $this->input->post("fy_start");
		$fy_end = $this->input->post("fy_end");

		$fy_start = $this->input->post("fy_start");
		$fy_end = $this->input->post("fy_end");
		$scheduler_time = $this->input->post("scheduler_time");
		$closing_date = $this->input->post("closing_date");
		$process = $this->input->post("process");

		$dataInsert = array("name" => $name,
							"email" => $email,
							"address" => $address,
							"fy_start" => $fy_start,
							"fy_end" => $fy_end,
							"scheduler_time" => $scheduler_time,
							"closing_date" => date("Y-m-d", strtotime($closing_date)),
							"process_list" => implode(",", $process));
		$this->Settings_model->update($dataInsert, $id);

		redirect(site_url("Settings"));
	}

	public function update_periode(){
		$this->load->model("Settings_model");

		$id_periode = $this->input->get("id_periode");

		$dataInsert = array("active" => 1);

		$this->Settings_model->deactivePeriode();
		$this->Settings_model->updatePeriode($dataInsert, $id_periode);


		// Create Connection File
		$oldFilePath = $this->config->item("conn_dest");

		// Specify the new file path
		$newFilePath = $this->config->item("conn_dest_new");

		// Rename the file
		rename($oldFilePath, $newFilePath);

		// Read content from the source file
		$sourceFilePath = $this->config->item("conn_template");
		$sourceContent = file_get_contents($sourceFilePath);

		$viewPeriode = $this->Settings_model->get_one_periode_by_id($id_periode);
		$sourceContent = str_replace('${db_host}', $viewPeriode->db_host, $sourceContent);
		$sourceContent = str_replace('${db_user}', $viewPeriode->db_login, $sourceContent);
		$sourceContent = str_replace('${db_password}', $viewPeriode->db_password, $sourceContent);
		$sourceContent = str_replace('${db_database}', $viewPeriode->db_database, $sourceContent);

		// Specify the path for the new file
		$destinationFilePath = $this->config->item("conn_dest");

		// Write content to the new file
		$writeSuccess = file_put_contents($destinationFilePath, $sourceContent);


		redirect(site_url("Settings"));
	}

	public function backup_database() {
		$this->load->dbutil();
        
        $prefs = array(
            'format'      => 'txt',    // txt or gzip
            'filename'    => 'db_backup.sql'
        );
        
        $backup = $this->dbutil->backup($prefs);
        
        $db_name = $this->config->item('database');
        $backup_file_name = $db_name . '_' . date("Y-m-d H-i-s") . '.sql';
        
        $this->load->helper('file');
        write_file($backup_file_name, $backup);
        
        $this->load->helper('download');
        force_download($backup_file_name, $backup);
	}

	public function Delete(){
		$this->load->model("Settings_model");
		$req = $this->input->get("d");
		$viewPeriode = $this->Settings_model->get_one_periode_by_id($req);
		$this->Settings_model->delete_periode($req);
		$this->Settings_model->drop_db($viewPeriode->db_database);

		redirect(site_url("Settings/periode"));
	}
}