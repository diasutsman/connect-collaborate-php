<?php

/**
* 
*/
class Quest_model extends CI_Model
{
	
	function __construct()
	{
		# code...
		parent::__construct(); 
	}

	public function get_quest($role){
		$query = $this->db->query("SELECT * FROM msquest WHERE active = 1 AND COALESCE(growthProject,0) = 0 AND (COALESCE(position,'') = ".$this->db->escape($role)." OR COALESCE(position,'') = '') ORDER BY seq ASC"); 

		return $query->result();
	}

	public function get_quest_growth($growth, $role){
		$query = $this->db->query("SELECT * FROM msquest WHERE active = 1 AND COALESCE(growthProject,0) = ".$this->db->escape($growth)." AND (COALESCE(position,'') = ".$this->db->escape($role)." OR COALESCE(position,'') = '') ORDER BY seq ASC"); 
		return $query->result();
	}

	public function get_one_quest($id){
		$query = $this->db->query("SELECT * FROM msquest_detail WHERE idQuestdet = ".$this->db->escape($id)); 
		return $query->row();
	}

    public function get_quest_det($userID, $role){
		$query = $this->db->query("SELECT q.*, uq.latitude, uq.last_update AS finish_date, uq.qrCode, uq.langitude, uq.finish FROM msquest_detail AS q
								   LEFT JOIN (
								   	SELECT idQuestdet, userID, latitude, langitude, qrCode, finish, MAX(last_update) AS last_update FROM user_quests
								   	GROUP BY idQuestdet, userID
								   	) AS uq ON q.idQuestdet = uq.idQuestdet AND uq.userID = ".$this->db->escape($userID)."
								   WHERE active = 1 AND (q.position = ".$this->db->escape($role)." OR COALESCE(q.position,'') = '')
								   ORDER BY seq ASC"); 
		return $query->result();
	}

	public function get_quest_det2($userID, $role){
		// $query = $this->db->query("SELECT q.*, COALESCE(uq.fulfill,0) AS fulfill, COALESCE(ur.redeem,0) AS redeem FROM msquest_detail AS q
		// 						   LEFT JOIN (
		// 						   	SELECT a.userID, u.advisorID, location, city, country, COUNT(DISTINCT DATE_FORMAT(attendanceDt, '%Y-%m-%d')) AS fulfill,
		// 							DATE_FORMAT(attendanceDt, '%Y-%m-%d') AS attendanceDt, qr, q.qrCodeID  
		// 							FROM attendance AS a
		// 							JOIN qr_lists AS q ON a.qr = q.qrCode
		// 							LEFT JOIN user_web AS u ON a.userID = u.userID 
		// 							WHERE COALESCE(a.has_process, 0) = 0
		// 							GROUP BY q.qrCodeID, a.userID, u.advisorID 
		// 						   	) AS uq ON q.qrCodeID = uq.qrCodeID AND (uq.userID = ".$this->db->escape($userID)." OR (q.countMember = 1 AND uq.advisorID = ".$this->db->escape($userID)."))
		// 						   	LEFT JOIN (
		// 						   	SELECT userID, idQuestdet, COUNT(DISTINCT redeemID) AS redeem 
		// 							FROM user_redeem 
		// 							GROUP BY userID, idQuestdet
		// 						   	) AS ur ON q.idQuestdet = ur.idQuestdet AND ur.userID = ".$this->db->escape($userID)." 
		// 						   WHERE active = 1");
		$query = $this->db->query("SELECT q.*, COALESCE(uq.fulfill,0) AS fulfill, COALESCE(ur.redeem,0) AS redeem FROM msquest_detail AS q
								   LEFT JOIN (
								   SELECT a.userID, a.location, a.city, a.country, COUNT(DISTINCT DATE_FORMAT(attendanceDt, '%Y-%m-%d')) AS fulfill,
									DATE_FORMAT(attendanceDt, '%Y-%m-%d %H:%i') AS attendanceDt, qr, q.qrCodeID, qd.idQuestdet   
									FROM attendance AS a
									JOIN qr_lists AS q ON a.qr = q.qrCode 
									LEFT JOIN user_web AS u ON a.userID = u.userID 
									LEFT JOIN msquest_detail AS qd ON q.idQuestdet= qd.idQuestdet OR qd.idQuestdet = q.idQuestdet2 OR qd.idQuestdet = q.idQuestdet3 
									WHERE (a.userID = ".$this->db->escape($userID)." OR (qd.countMember = 1 AND u.advisorID = ".$this->db->escape($userID).")) AND COALESCE(qd.growthProject,0) = 0  
									GROUP BY qd.idQuestdet 
									) AS uq ON q.idQuestdet = uq.idQuestdet 
								   	LEFT JOIN (
								   	SELECT userID, idQuestdet, COUNT(DISTINCT redeemID) AS redeem 
									FROM user_redeem 
									GROUP BY userID, idQuestdet
								   	) AS ur ON q.idQuestdet = ur.idQuestdet AND ur.userID = ".$this->db->escape($userID)." 
								   WHERE active = 1 AND (COALESCE(q.position,'') = ".$this->db->escape($role)." OR COALESCE(q.position,'') = '')
								   ORDER BY seq ASC");
		return $query->result();
	}

	public function get_quest_det2_growth($userID, $growth, $role){
		$query = $this->db->query("SELECT q.*, COALESCE(p.titledet,'') AS parentNm, uq.stats, uq.reason, uq.progressID, COALESCE(pr.stats,'') AS parentStats 
								FROM msquest_detail AS q
							   LEFT JOIN msquest_detail p ON q.parentID = p.idQuestdet  
							   LEFT JOIN viewMaxProgress AS vmp ON p.idQuestdet = vmp.idQuestdet AND vmp.userID = ".$this->db->escape($userID)."  
							   LEFT JOIN progress AS pr ON vmp.progressID = pr.progressID AND pr.userID = ".$this->db->escape($userID)."  
							   LEFT JOIN (
								SELECT a.userID, u.advisorID, a.location, a.city, a.country,  
								progressDt AS attendanceDt, a.qr, a.idQuestdet, a.progressID, COALESCE(a.stats,'') AS stats, a.reason    
								FROM progress AS a 
								LEFT JOIN qr_lists AS q ON a.qr = q.qrCode 
								LEFT JOIN msquest_detail AS qd ON a.idQuestdet= qd.idQuestdet  OR q.idQuestdet2 = qd.idQuestdet OR q.idQuestdet3 = qd.idQuestdet  
								JOIN viewMaxProgress AS vmp ON a.progressID = vmp.progressID 
								LEFT JOIN user_web AS u ON a.userID = u.userID  
								WHERE (a.userID = ".$this->db->escape($userID)." OR (qd.countMember = 1 AND u.advisorID = ".$this->db->escape($userID).")) AND qd.active = 1 AND COALESCE(qd.growthProject,0) = ".$this->db->escape($growth)." 
								GROUP BY a.idQuestdet 
									) AS uq ON q.idQuestdet = uq.idQuestdet 
								   	LEFT JOIN (
								   	SELECT userID, idQuestdet, COUNT(DISTINCT redeemID) AS redeem 
									FROM user_redeem 
									GROUP BY userID, idQuestdet
								   	) AS ur ON q.idQuestdet = ur.idQuestdet AND ur.userID = ".$this->db->escape($userID)." 
								   WHERE q.active = 1 AND (q.position = ".$this->db->escape($role)." OR COALESCE(q.position,'') = '')
								   ORDER BY seq ASC");
		return $query->result();
	}

	public function get_quest_by_id($id,$userID){
		// $query = $this->db->query("SELECT q.*, COALESCE(uq.fulfill,0) AS fulfill, COALESCE(ur.redeem,0) AS redeem FROM msquest_detail AS q
		// 						   LEFT JOIN (
		// 						   	SELECT a.userID, u.advisorID, location, city, country, COUNT(DISTINCT DATE_FORMAT(attendanceDt, '%Y-%m-%d')) AS fulfill,
		// 							DATE_FORMAT(attendanceDt, '%Y-%m-%d') AS attendanceDt, qr, q.qrCodeID  
		// 							FROM attendance AS a
		// 							JOIN qr_lists AS q ON a.qr = q.qrCode
		// 							LEFT JOIN user_web AS u ON a.userID = u.userID 
		// 							WHERE COALESCE(a.has_process, 0) = 0
		// 							GROUP BY q.qrCodeID, a.userID, u.advisorID 
		// 						   	) AS uq ON q.qrCodeID = uq.qrCodeID AND (uq.userID = ".$this->db->escape($userID)." OR (q.countMember = 1 AND uq.advisorID = ".$this->db->escape($userID)."))
		// 						   	LEFT JOIN (
		// 						   	SELECT userID, idQuestdet, COUNT(DISTINCT redeemID) AS redeem 
		// 							FROM user_redeem 
		// 							GROUP BY userID, idQuestdet
		// 						   	) AS ur ON q.idQuestdet = ur.idQuestdet AND ur.userID = ".$this->db->escape($userID)." 
		// 						   WHERE q.idQuestdet = ".$this->db->escape($id)); 
		$query = $this->db->query("SELECT q.*, COALESCE(uq.fulfill,0) AS fulfill, COALESCE(ur.redeem,0) AS redeem, uq2.stats, COALESCE(p.titledet,'') AS parentNm, COALESCE(pr.stats,'') AS parentStats FROM msquest_detail AS q 
									LEFT JOIN msquest_detail p ON q.parentID = p.idQuestdet  
								    LEFT JOIN viewMaxProgress AS vmp ON p.idQuestdet = vmp.idQuestdet AND vmp.userID = ".$this->db->escape($userID)."  
							   		LEFT JOIN progress AS pr ON vmp.progressID = pr.progressID AND pr.userID = ".$this->db->escape($userID)."  
								   LEFT JOIN (
									SELECT a.userID, u.advisorID, a.location, city, country, SUM(fulfill) AS fulfill, 
									SUM(
									CASE 
									WHEN a.has_process = 0 THEN 1 
									ELSE 0 
									END) AS real_fulfill, attendanceDt, qr, qd.idQuestdet   
									FROM viewAttSummary AS a 
									LEFT JOIN qr_lists AS q ON a.qr = q.qrCode 
									LEFT JOIN msquest_detail AS qd ON q.idQuestdet= qd.idQuestdet OR qd.idQuestdet = q.idQuestdet2 OR qd.idQuestdet = q.idQuestdet3 
									LEFT JOIN user_web AS u ON a.userID = u.userID  
									
									WHERE (a.userID = ".$this->db->escape($userID)." OR (qd.countMember = 1 AND u.advisorID = ".$this->db->escape($userID)."))
									GROUP BY qd.idQuestdet 
										) AS uq ON q.idQuestdet = uq.idQuestdet 
									LEFT JOIN (
										SELECT a.userID, u.advisorID, a.location, a.city, a.country,  
										progressDt AS attendanceDt, a.qr, a.idQuestdet, a.progressID, COALESCE(a.stats,'') AS stats, a.reason    
										FROM progress AS a 
										LEFT JOIN qr_lists AS q ON a.qr = q.qrCode 
										LEFT JOIN msquest_detail AS qd ON a.idQuestdet= qd.idQuestdet 
										JOIN viewMaxProgress AS vmp ON a.progressID = vmp.progressID 
										LEFT JOIN user_web AS u ON a.userID = u.userID  
										WHERE (a.userID = ".$this->db->escape($userID)." OR (qd.countMember = 1 AND u.advisorID = ".$this->db->escape($userID).")) AND qd.active = 1 AND COALESCE(qd.growthProject,0) = 1 
										GROUP BY a.idQuestdet 
									) AS uq2 ON q.idQuestdet = uq2.idQuestdet 
								   	LEFT JOIN (
								   	SELECT userID, idQuestdet, COUNT(DISTINCT redeemID) AS redeem 
									FROM user_redeem 
									GROUP BY userID, idQuestdet
								   	) AS ur ON q.idQuestdet = ur.idQuestdet AND ur.userID = ".$this->db->escape($userID)." 
								   WHERE q.idQuestdet = ".$this->db->escape($id)); 
		return $query->row();
	}

}