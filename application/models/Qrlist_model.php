<?php

/**
* 
*/
class Qrlist_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_qrlist(){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE active = 1"); 
		return $query->result();
	}

	public function get_qrlist_by_code($qrCode){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE active = 1 AND qrCode = ".$this->db->escape($qrCode)); 
		return $query->row();
	}

	public function get_radius_qrlist($qrCodeID){
		$query = $this->db->query("SELECT * FROM maps_radius WHERE active = 1 AND qrCodeID = ".$this->db->escape($qrCodeID)); 
		return $query->result();
	}

}