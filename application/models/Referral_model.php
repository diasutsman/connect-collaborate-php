<?php

/**
* 
*/
class Referral_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_referral_lists($userID){
		$query = $this->db->query("SELECT r.*, u.employee_name, u.Position, rl.linkUrl FROM referrals AS r
								  LEFT JOIN user_web as u ON r.refer_userID = u.userID 
								  LEFT JOIN referral_links AS rl ON r.referral_code = rl.referral_code  
								  WHERE r.userID = ".$this->db->escape($userID)); 
		return $query->result();
	}

	public function get_referral_by_code_user($code, $userID){
		$query = $this->db->query("SELECT * FROM referrals
								  WHERE refer_userID = ".$this->db->escape($userID)." AND referral_code = ".$this->db->escape($code)); 
		return $query->row();
	}

	public function delete_referral($r){
		$this->db->where("referralID",$r);
		$this->db->delete("referrals");
	}

	public function add($data){
		if ($this->db->insert('referrals',$data)) {
			return $this->db->insert_id();
		}
	}
}