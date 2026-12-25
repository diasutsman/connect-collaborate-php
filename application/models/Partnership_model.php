<?php

/**
* 
*/
class Partnership_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_partnership_requesets(){
    $query = $this->db->query("SELECT hr.*, COALESCE(u.employee_name, '') AS employee_name, COALESCE(u2.employee_name, '') AS advisor_name 
                               FROM partnership_requests AS hr
                               LEFT JOIN user_web AS u ON hr.userID = u.userID
                               LEFT JOIN user_web AS u2 ON hr.advisorID = u2.userID   
                               WHERE active = 1"); 
    return $query->result();
  }

  public function get_requests_by_id($id){
    $query = $this->db->query("SELECT hr.*, COALESCE(u.employee_name, '') AS employee_name, COALESCE(u2.employee_name, '') AS advisor_name 
                               FROM partnership_requests AS hr
                               LEFT JOIN user_web AS u ON hr.userID = u.userID
                               LEFT JOIN user_web AS u2 ON hr.advisorID = u2.userID   
                               WHERE requestID = ".$this->db->escape($id)); 
    return $query->row();
  }

  public function get_requests_by_userID($user){
    $query = $this->db->query("SELECT hr.*, COALESCE(u.employee_name, '') AS employee_name, COALESCE(u2.employee_name, '') AS advisor_name 
                               FROM partnership_requests AS hr
                               LEFT JOIN user_web AS u ON hr.userID = u.userID
                               LEFT JOIN user_web AS u2 ON hr.advisorID = u2.userID   
                               WHERE hr.userID = ".$this->db->escape($user)); 
    return $query->row();
  }

  public function delete($r){
    $this->db->where("requestID",$r);
    $this->db->delete("partnership_requests");
  }

  public function add($data){
    if ($this->db->insert('partnership_requests',$data)) {
      return $this->db->insert_id();
    }
  }

  public function update($id, $data){
    $this->db->set($data);
    $this->db->where("requestID",$id);
    $this->db->update("partnership_requests");
  }
}