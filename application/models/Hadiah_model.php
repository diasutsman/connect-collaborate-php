<?php

/**
* 
*/
class Hadiah_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_active_hadiah(){
		$query = $this->db->query("SELECT * FROM hadiah  
								  WHERE active = 1"); 
		return $query->result();
	}

	public function get_hadiah_by_id($hadiahID){
		$query = $this->db->query("SELECT * FROM hadiah  
								  WHERE hadiahID = ".$this->db->escape($hadiahID)); 
		return $query->row();
	}

	public function delete_hadiah($r){
		$this->db->where("hadiahID",$r);
		$this->db->delete("hadiah");
	}

	public function add($data){
		if ($this->db->insert('hadiah',$data)) {
			return $this->db->insert_id();
		}
	}
}