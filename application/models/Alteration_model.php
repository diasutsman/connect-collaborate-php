<?php

/**
* 
*/
class Alteration_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

    public function get_all_type(){
		$query = $this->db->query("SELECT a.*, u2.employee_name AS api_name, u.employee_name, u.username FROM alteration_hist AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID
									LEFT JOIN user_web AS u2 ON a.api_userID = u2.userID
									order by a.last_update DESC");
 
		return $query->result();
	}

    public function get_one_by_id($req){
		$query = $this->db->query("SELECT a.*, u2.employee_name AS api_name, u.employee_name, u.username FROM alteration_hist AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID
									LEFT JOIN user_web AS u2 ON a.api_userID = u2.userID
									WHERE histID = ".$this->db->escape($req));
		return $query->row();
	}

	public function add($data) {
		$id = $this->db->insert("alteration_hist", $data);
		return $id;
	}
}