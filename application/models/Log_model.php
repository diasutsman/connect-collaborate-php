<?php

/**
* 
*/
class Log_Model extends CI_Model
{
	
	function __construct()
	{
		parent::__construct();
	}

	public function get_action(){
		$query = $this->db->query("SELECT DISTINCT actions FROM hist_log");
		return $query->result();
	}

	public function get_total_log($actions, $start, $keyword, $user, $sd, $ed){
		$query = $this->db->query("SELECT COUNT(l.logID) AS Jml FROM hist_log AS l JOIN user_web AS u ON l.userID = u.userID WHERE actions LIKE '%".$actions."%' AND dataText LIKE ".$this->db->escape("%".$keyword."%")." AND l.userID LIKE ".$this->db->escape($user)." AND logDt BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed))));
		return $query->row()->Jml;
	}

	public function get_value_log($actions, $start, $keyword, $user, $sd, $ed){
		$end = $start + 25;
		$query = $this->db->query("SELECT l.*, u.employee_name, u.username FROM hist_log AS l JOIN user_web AS u ON l.userID = u.userID WHERE actions LIKE '%".$actions."%' AND (dataText LIKE ".$this->db->escape("%".$keyword."%")." OR additional LIKE ".$this->db->escape("%".$keyword."%").") AND l.userID LIKE ".$this->db->escape($user)." AND logDt BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
								  ORDER BY logDt DESC
								  LIMIT ".$start.",25");
		return $query->result();
	}

	public function get_all_value_log($actions, $keyword, $user, $sd, $ed) {
		$query = $this->db->query("SELECT l.*, u.employee_name, u.username FROM hist_log AS l JOIN user_web AS u ON l.userID = u.userID WHERE actions LIKE '%".$actions."%' AND (dataText LIKE ".$this->db->escape("%".$keyword."%")." OR additional LIKE ".$this->db->escape("%".$keyword."%").") AND l.userID LIKE ".$this->db->escape($user)." AND logDt BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
								  ORDER BY logDt DESC");
		return $query->result();
	}

	public function get_events($logID){
		$query = $this->db->query("SELECT * FROM event_tracking WHERE histID = ".$this->db->escape($logID));
		return $query->result();
	}

	public function get_total_log_full($actions, $start, $keyword, $additional, $user, $sd, $ed){
		$query = $this->db->query("SELECT COUNT(l.logID) AS Jml FROM hist_log AS l JOIN user_web AS u ON l.userID = u.userID WHERE actions LIKE '%".$actions."%' AND dataText LIKE ".$this->db->escape("%".$keyword."%")." AND l.userID LIKE ".$this->db->escape($user)." AND l.additional LIKE ".$this->db->escape($additional)." AND logDt BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed))));
		return $query->row()->Jml;
	}

	public function get_value_log_full($actions, $start, $keyword, $additional, $user, $sd, $ed){
		$end = $start + 25;
		$query = $this->db->query("SELECT l.*, u.employee_name, u.username FROM hist_log AS l JOIN user_web AS u ON l.userID = u.userID WHERE actions LIKE '%".$actions."%' AND dataText LIKE ".$this->db->escape("%".$keyword."%")." AND l.userID LIKE ".$this->db->escape($user)." AND l.additional LIKE ".$this->db->escape($additional)." AND logDt BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed)))."
								  ORDER BY logDt DESC
								  LIMIT ".$start.",25");
		return $query->result();
	}

	public function get_total_mail($actions, $condition, $start, $keyword, $email, $sd, $ed){
		$actionWhere = "";
		if ($actions == "SPK") {
			$actionWhere = "mailMsg LIKE '%laporan SPK%' AND ";
		} else if ($actions == "SO") {
			$actionWhere = "mailMsg NOT LIKE '%laporan SPK%' AND ";
		}

		$condWhere = "";
		if ($condition == "1") {
			$condWhere = "responseTxt NOT LIKE '%error%' AND ";
		} else if ($condition == "0") {
			$condWhere = "responseTxt LIKE '%error%' AND responseTxt <> '' AND ";
		} else if ($condition == "-1") {
			$condWhere = "COALESCE(responseTxt,'') = '' AND ";
		}

		$query = $this->db->query("SELECT COUNT(l.launchID) AS Jml FROM mail_launch as l JOIN mail_list as m ON l.toAddress = m.email WHERE ".$actionWhere." ".$condWhere." (mailMsg LIKE ".$this->db->escape("%".$keyword."%")." OR mailTitle LIKE ".$this->db->escape("%".$keyword."%").") AND mailMsg <> '' AND l.toAddress LIKE ".$this->db->escape($email)." AND sent_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed))." 23:59:59"));
		return $query->row()->Jml;
	}

	public function get_value_mail($actions, $condition, $start, $keyword, $email, $sd, $ed){
		$actionWhere = "";
		if ($actions == "SPK") {
			$actionWhere = "mailMsg LIKE '%laporan SPK%' AND ";
		} else if ($actions == "SO") {
			$actionWhere = "mailMsg NOT LIKE '%laporan SPK%' AND ";
		}

		$condWhere = "";
		if ($condition == "1") {
			$condWhere = "responseTxt NOT LIKE '%error%' AND ";
		} else if ($condition == "0") {
			$condWhere = "responseTxt LIKE '%error%' AND responseTxt <> '' AND ";
		} else if ($condition == "-1") {
			$condWhere = "COALESCE(responseTxt,'') = '' AND ";
		}
		$end = $start + 25;
		$query = $this->db->query("SELECT l.*, m.contactNm FROM mail_launch as l JOIN mail_list as m ON l.toAddress = m.email WHERE ".$actionWhere." ".$condWhere." (mailMsg LIKE ".$this->db->escape("%".$keyword."%")." OR mailTitle LIKE ".$this->db->escape("%".$keyword."%").") AND mailMsg <> '' AND l.toAddress LIKE ".$this->db->escape($email)." AND sent_date BETWEEN ".$this->db->escape(date('Y-m-d', strtotime($sd)))." AND ".$this->db->escape(date('Y-m-d', strtotime($ed))." 23:59:59")."
								  ORDER BY sent_date DESC
								  LIMIT ".$start.",25");
		return $query->result();
	}

	public function add($data){
		$this->db->insert("hist_log",$data);
		return $this->db->insert_id();
	}
}