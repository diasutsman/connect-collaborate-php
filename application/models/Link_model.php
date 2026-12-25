<?php

/**
* 
*/
class Link_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_referral_link($token){
		$query = $this->db->query("SELECT * FROM referral_links WHERE referral_code = ".$this->db->escape($token)); 
		return $query->row();
	}

	public function delete_link($r){
		$this->db->where("linkID",$r);
		$this->db->delete("referral_links");
	}

	public function add($data){
		if ($this->db->insert('referral_links',$data)) {
			return $this->db->insert_id();
		}
	}
}