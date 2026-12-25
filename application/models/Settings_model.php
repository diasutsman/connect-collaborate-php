<?php

/**
* 
*/
class Settings_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
		$this->load->dbutil();
	}

	public function get_all_settings(){
		$query = $this->db->query("SELECT * from settings");
		return $query->row();
	}
	public function get_ai_settings(){
		$query = $this->db->query("SELECT * from msconfig");
		return $query->row();
	}
	public function add($data){
		if ($this->db->insert('settings',$data)) {
			return true;
		}
	}

	public function update($data,$ID){
		$this->db->set($data);
		$this->db->where("id",$ID);
		$this->db->update("settings");
	}
}