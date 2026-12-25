<?php
class News_model extends CI_Model
{
	function __construct()
	{
		parent::__construct();
		$this->load->database();
	}


	function get_blog($type = "", $search = "")
	{

		$sql = "SELECT DISTINCT b.*, p.userID, COALESCE(p.name,'') AS name, MAX(p.dateReg) AS dateReg FROM msblog AS b 
				LEFT JOIN daftarpeserta AS p ON b.idblog = p.idblog AND p.userID = '".$this->session->userdata("userID")."'
				WHERE type LIKE '%".$type."%' AND visible = 1 AND (title LIKE '%".$search."%' OR subtitle LIKE '%".$search."%')
				GROUP BY b.idblog
				ORDER BY type ASC, created_date DESC";
		
		$query = $this->db->query($sql);
		return $query->result();
	}

    function get_blog_by_id($id)
	{
		$query = $this->db->query("SELECT b.*, p.userID, COALESCE(p.name,'') AS name, MAX(p.dateReg) AS dateReg FROM msblog AS b 
				LEFT JOIN daftarpeserta AS p ON b.idblog = p.idblog AND p.userID = '".$this->session->userdata("userID")."'
				WHERE b.idblog = ".$this->db->escape($id)."
				GROUP BY b.idblog");
		return $query->row();
	}

}