<?php

/**
* 
*/
class User_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_one_user_by_id($userID){
		$query = $this->db->query("SELECT u.*, COALESCE(u.unit_code, '') AS unit_code, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  WHERE u.userID = ".$this->db->escape($userID)."
								  GROUP BY u.userID"); 
		$row = $query->row();
		return $row;
	}

	public function get_userweb($advisorID,$position) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position =".$this->db->escape($position)." AND advisorID = ".$this->db->escape($advisorID)); 
		return $query->result();
	}

	public function get_agents() {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE active = 1 AND COALESCE(agent_code,'') != ''"); 
		return $query->result();
	}

	public function get_prospek($advisorID) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position = 'Prospect' AND advisorID = ".$this->db->escape($advisorID)); 
		return $query->result();
	}

	public function get_clients($advisorID) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position = 'Client' AND advisorID = ".$this->db->escape($advisorID)); 
		return $query->result();
	}

	public function get_partners($advisorID) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position = 'Partner' AND advisorID = ".$this->db->escape($advisorID)); 
		return $query->result();
	}

	public function get_nasabah($advisorID) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position = 'Nasabah' AND advisorID = ".$this->db->escape($advisorID)); 
		return $query->result();
	}

	public function get_one_user_by_polis_spaj($polis, $spaj) {
		$query = $this->db->query("SELECT * FROM user_web 
								  WHERE Position = 'Nasabah' AND ((nopolis = ".$this->db->escape($polis)." AND COALESCE(nopolis,'') <> '') OR (nospkj = ".$this->db->escape($spaj)." AND COALESCE(nospkj,'') <> ''))"); 
		return $query->row();
	}

	public function get_leaderboard_points($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)." 
								  GROUP BY u.userID
								  ORDER BY u.tmp_poin DESC
								  LIMIT 20"); 
		return $query->result();
	}

	public function get_leaderboard_clients($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)." 
								  GROUP BY u.userID
								  ORDER BY COUNT(DISTINCT u2.userID) DESC
								  LIMIT 20"); 
		return $query->result();
	}

	public function get_leaderboard_partners($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)." 
								  GROUP BY u.userID
								  ORDER BY COUNT(DISTINCT u3.userID) DESC
								  LIMIT 20"); 
		return $query->result();
	}

	public function get_leaderboard_api($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners, COUNT(DISTINCT u4.userID) AS jml_nasabah, SUM(u4.api) AS total_api  FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  LEFT JOIN user_web as u4 ON u4.advisorID = u.userID AND u4.Position = 'Nasabah'
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)." 
								  GROUP BY u.userID
								  ORDER BY SUM(u4.api) DESC
								  LIMIT 20"); 
		return $query->result();
	}

	public function get_leaderboard_polis($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners, COUNT(DISTINCT u4.userID) AS jml_nasabah, SUM(u4.api) AS total_api  FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  LEFT JOIN user_web as u4 ON u4.advisorID = u.userID AND u4.Position = 'Nasabah'
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)." 
								  GROUP BY u.userID
								  ORDER BY COUNT(DISTINCT u4.userID) DESC
								  LIMIT 20"); 
		return $query->result();
	}

	public function get_leaderboard_klaim($position = "%"){
		$query = $this->db->query("SELECT u.*, COUNT(DISTINCT r.refer_userID) AS jml_referrals, COUNT(DISTINCT hr.requestID) AS jml_requests, COUNT(DISTINCT u2.userID) AS jml_clients, COUNT(DISTINCT u3.userID) AS jml_partners, COUNT(DISTINCT u4.userID) AS jml_nasabah, SUM(u4.api) AS total_api, SUM(COALESCE(ka.nominal_klaim,0)) AS total_klaim  FROM user_web as u 
								  LEFT JOIN referrals AS r ON u.userID = r.userID
								  LEFT JOIN hadiah_requests as hr ON u.userID = hr.userID 
								  LEFT JOIN user_web as u2 ON u2.advisorID = u.userID AND u2.Position = 'Client'
								  LEFT JOIN user_web as u3 ON u3.advisorID = u.userID AND u3.Position = 'Partner'
								  LEFT JOIN user_web as u4 ON u4.advisorID = u.userID AND u4.Position = 'Nasabah'
								  LEFT JOIN klaim_answer as ka ON ka.advisorID = u.userID 
								  WHERE u.active = 1 AND u.Position LIKE ".$this->db->escape($position)."
								  GROUP BY u.userID
								  ORDER BY SUM(COALESCE(ka.nominal_klaim,0)) DESC
								  LIMIT 20"); 
		
		return $query->result();
	}


	public function get_user_by_username($username){
		$query = $this->db->query("SELECT * FROM user_web
								   WHERE username = ".$this->db->escape($username));
		return $query->row();
	}

	public function get_user_by_referral($ref_code){
		$query = $this->db->query("SELECT * FROM user_web
								   WHERE referral_code = ".$this->db->escape($ref_code));
		return $query->row();
	}

	public function get_user_by_postition_client(){
		$query = $this->db->query("SELECT * FROM user_web WHERE Position = 'Client'");
		return $query->result();
	}

	public function get_user_by_postition_partner($userID){
		$query = $this->db->query("SELECT u.*, pr.requestID, pr.stats, pr.last_update
								  FROM user_web as u 
								  JOIN partnership_requests AS pr ON pr.userID=u.userID 
								  WHERE u.advisorID = ".$this->db->escape($userID)." AND pr.stats IN ('N','P')");
		return $query->result();
	}

	public function get_user_by_postition_partner_A($userID){
		$query = $this->db->query("SELECT u.*, pr.requestID, pr.stats, pr.last_update 
								   FROM user_web as u 
								   JOIN partnership_requests AS pr ON pr.userID=u.userID 
								   WHERE u.advisorID = ".$this->db->escape($userID)." AND pr.stats='A'");
		return $query->result();
	}

	public function get_user_by_postition_partner_R($userID){
		$query = $this->db->query("SELECT u.*, pr.requestID, pr.stats, pr.last_update 
								   FROM user_web as u 
								   JOIN partnership_requests AS pr ON pr.userID=u.userID 
								   WHERE u.advisorID = ".$this->db->escape($userID)." AND pr.stats='R'");
		return $query->result();
	}

	public function get_advisor_list(){
		$query = $this->db->query("SELECT * FROM user_web WHERE Position = 'Advisor' AND active = 1");
		return $query->result();
	}

	public function get_reflink_by_user($userID, $type){
		$query = $this->db->query("SELECT * FROM referral_links 
								   WHERE userID = ".$this->db->escape($userID)." AND ref_type = ".$this->db->escape($type)." AND active = 1");
		return $query->row();
	}

	public function get_reflink_by_code($ref_code, $type){
		$query = $this->db->query("SELECT * FROM referral_links 
								   WHERE referral_code = ".$this->db->escape($ref_code)." AND ref_type = ".$this->db->escape($type));
		return $query->row();
	}

	function getUserByPosition($position) {
		$query = $this->db->select()
						  ->from("user_web")
						  ->where("Position", $position)
						  ->get();
		return $query->result();
	}

	public function getTimelineUser($userID) {
		$query = $this->db->select()
						  ->from("user_timeline")
						  ->where("userID", $userID)
						  ->order_by("last_update", "DESC")
						  ->get();
		return $query->result();
	}

	public function delete_user($r){
		$this->db->where("userID",$r);
		$this->db->delete("user_web");
	}

	public function delete_user_in($r){
		$this->db->where_in("userID",$r);
		$this->db->delete("user_web");
	}

	public function add($data){
		if ($this->db->insert('user_web',$data)) {
			return $this->db->insert_id();
		}
	}

	public function add_timeline($data){
		if ($this->db->insert('user_timeline',$data)) {
			return $this->db->insert_id();
		}
	}

	public function add_note($data,$ID){
		$this->db->set($data);
		$this->db->where("userID",$ID);
		$this->db->update("user_web");
	}

	public function update_status($data,$ID){
		$this->db->set($data);
		$this->db->where("userID",$ID);
		$this->db->update("user_web");
	}

	public function add_reflink($data){
		if ($this->db->insert('referral_links',$data)) {
			return $this->db->insert_id();
		}
	}

	public function get_all_user_update($data){
		$query = $this->db->query("SELECT * FROM `user_web` WHERE `userID` ='".$this->input->get("d")."'");
		return $query->result();
	}

	public function get_all_user_id($data){
		$query = $this->db->query("SELECT * FROM `user_web` WHERE `userID` =".$this->db->escape($data));
		return $query->row();
	}

	public function update($data,$ID){
		$this->db->set($data);
		$this->db->where("userID",$ID);
		$this->db->update("user_web");
	}

	public function update_reflink_user($data,$ID, $type){
		$this->db->set($data);
		$this->db->where("userID",$ID);
		$this->db->where("ref_type",$type);
		$this->db->update("referral_links");
	}

	public function update_by_username($data,$username){
		$this->db->set($data);
		$this->db->where("username",$username);
		$this->db->update("user_web");
	}
}