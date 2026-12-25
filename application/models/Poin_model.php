<?php

/**
* 
*/
class Poin_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_poin_hists($userID){
		$query = $this->db->query("SELECT ph.*, COALESCE(u.employee_name, ph.refer_userID) AS employee_name, rl.linkUrl FROM poin_hists AS ph
								  LEFT JOIN user_web as u ON ph.refer_userID = u.userID 
								  LEFT JOIN referral_links AS rl ON ph.referral_code = rl.referral_code  
								  WHERE ph.userID = ".$this->db->escape($userID)); 
		return $query->result();
	}

	public function get_poin_hists_date($userID, $type, $sd, $ed){
		$type = ($type == "") ? "%" : $type;
		$query = $this->db->query("SELECT SUM(ph.poin) AS poin FROM poin_hists AS ph
								  LEFT JOIN user_web as u ON ph.refer_userID = u.userID 
								  LEFT JOIN referral_links AS rl ON ph.referral_code = rl.referral_code  
								  WHERE ph.userID = ".$this->db->escape($userID)." AND ph.ref_type LIKE ".$this->db->escape($type)." AND ph.last_update BETWEEN ".$this->db->escape($sd)." AND ".$this->db->escape($ed." 23:59:59")); 
		return ($query->row() != null) ? $query->row()->poin : 0;
	}

	public function delete_user($r){
		$this->db->where("userID",$r);
		$this->db->delete("poin_hists");
	}

	public function delete_user_in($r){
		$this->db->where_in("userID",$r);
		$this->db->delete("poin_hists");
	}

	public function add($data){
		if ($this->db->insert('poin_hists',$data)) {
			return $this->db->insert_id();
		}
	}
}