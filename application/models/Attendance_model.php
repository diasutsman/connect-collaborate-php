<?php

/**
* 
*/
class Attendance_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_all_type($userID){
		$query = $this->db->query("SELECT a.*, q.qrName, u.employee_name, u.username FROM attendance AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID 
									LEFT JOIN qr_lists AS q ON a.qr = q.qrCode 
									WHERE a.userID = ".$this->db->escape($userID)." 
									order by a.attendanceDt DESC");
 
		return $query->result();
	}

	public function get_one_type($userID){
		$query = $this->db->query("SELECT a.*, u.employee_name, u.username FROM attendance AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID 
									WHERE a.userID = ".$this->db->escape($userID)." 
									order by a.attendanceDt DESC");
 
		return $query->row();
	}

	public function get_one_type_quests($userID, $questType){
		$query = $this->db->query("SELECT a.*, u.employee_name, u.username, q.qrName FROM attendance AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID 
									JOIN qr_lists as q ON a.qr = q.qrCode 
									WHERE a.userID = ".$this->db->escape($userID)." AND q.qrType = ".$this->db->escape($questType)."
									order by a.attendanceDt DESC");
 
		return $query->row();
	}

	public function get_one_type_by_qr($userID, $qr){
		$query = $this->db->query("SELECT a.*, u.employee_name, u.username FROM attendance AS a
									LEFT JOIN user_web AS u ON a.userID = u.userID 
									WHERE a.userID = ".$this->db->escape($userID)." AND qr = ".$this->db->escape($qr)."
									order by a.attendanceDt DESC");
 
		return $query->row();
	}

	public function add($data) {
		$id = $this->db->insert("attendance", $data);
		return $id;
	}

	public function add_quests($data) {
		$id = $this->db->insert("user_quests", $data);
		return $id;
	}

	public function reset_attendance($idQuestdet, $userID) {
		$this->db->query("UPDATE attendance AS a
				JOIN qr_lists AS q ON a.qr = q.qrCode
				SET a.has_process = 1
				WHERE COALESCE(a.has_process, 0) = 0 AND a.userID = ".$this->db->escape($userID)." AND q.idQuestdet = ".$this->db->escape($idQuestdet));
	}
}