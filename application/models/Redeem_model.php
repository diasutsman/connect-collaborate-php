<?php

/**
* 
*/
class Redeem_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_redeem_requests($userID){
    $query = $this->db->query("SELECT hr.*, qd.titledet, qd.titledesc, COALESCE(u.employee_name, '') AS employee_name FROM user_redeem AS hr
                               LEFT JOIN msquest_detail AS qd ON hr.idQuestdet = qd.idQuestdet
                               LEFT JOIN user_web AS u ON hr.userID = u.userID  
                               WHERE hr.userID = ".$this->db->escape($userID)); 
    return $query->result();
  }

  public function delete($r){
    $this->db->where("redeemID",$r);
    $this->db->delete("user_redeem");
  }

  public function add($data){
    if ($this->db->insert('user_redeem',$data)) {
      return $this->db->insert_id();
    }
  }
}