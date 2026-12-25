<?php

/**
* 
*/
class Radius_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_active_radius(){
		$query = $this->db->query("SELECT * FROM maps_radius  
								  WHERE active = 1 AND radiusType = 'ABSENCE'"); 
		return $query->result();
	}

	public function get_radius_by_id($hadiahID){
		$query = $this->db->query("SELECT * FROM maps_radius  
								  WHERE radiusID = ".$this->db->escape($hadiahID)); 
		return $query->row();
	}

	public function delete_radius($r){
		$this->db->where("radiusID",$r);
		$this->db->delete("maps_radius");
	}

	public function add($data){
		if ($this->db->insert('maps_radius',$data)) {
			return $this->db->insert_id();
		}
	}
}