<?php

/**
* 
*/
class Qrcode_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_all_qrlist(){
		$query = $this->db->query("SELECT * FROM qr_lists"); 
		return $query->result();
	}

	public function get_qrlist(){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE active = 1"); 
		return $query->result();
	}

	public function get_qrlist_by_code($qrCode){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE active = 1 AND qrCode = ".$this->db->escape($qrCode)); 
		return $query->row();
	}

	public function get_qrlist_by_id($id){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE qrCodeID = ".$this->db->escape($id)); 
		return $query->row();
	}

	public function get_list_qrlist_by_id($id){
		$query = $this->db->query("SELECT * FROM qr_lists WHERE qrCodeID = ".$this->db->escape($id)); 
		return $query->result();
	}

	public function delete($r){
		$this->db->where("qrCodeID",$r);
		$this->db->delete("qr_lists");
	}

    public function add($data){
		if ($this->db->insert('qr_lists',$data)) {
			return $this->db->insert_id();
		}
	}

    public function update($data,$ID){
		$this->db->set($data);
		$this->db->where("qrCodeID",$ID);
		$this->db->update("qr_lists");
	}
}