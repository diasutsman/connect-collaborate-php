<?php

/**
* 
*/
class Polis_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_polis_reviews(){
    $query = $this->db->query("SELECT hr.*, COALESCE(u.employee_name, '') AS employee_name, COALESCE(u2.employee_name, '') AS advisor_name 
                               FROM polis_reviews AS hr
                               LEFT JOIN user_web AS u ON hr.userID = u.userID
                               LEFT JOIN user_web AS u2 ON hr.advisorID = u2.userID   
                               WHERE active = 1"); 
    return $query->result();
  }

  public function get_one_polis_answers_by_user($id) {
    $query = $this->db->query("SELECT u.*, a.*, a.last_update AS last_update FROM polis_answer AS a
                               LEFT JOIN user_web AS u ON a.userID = u.userID
                               WHERE a.userID = ".$this->db->escape($id)."
                               ORDER BY a.answerID DESC
                               LIMIT 1");
    return $query->row();
  }

  public function get_one_polis_answers_by_id($id) {
    $query = $this->db->query("SELECT u.*, a.*, a.last_update AS last_update FROM polis_answer AS a
                               LEFT JOIN user_web AS u ON a.userID = u.userID   
                               WHERE a.answerID = ".$this->db->escape($id));
    return $query->row();
  }

  public function delete($r){
    $this->db->where("reviewID",$r);
    $this->db->delete("polis_reviews");
  }

  public function add($data){
    if ($this->db->insert('polis_reviews',$data)) {
      return $this->db->insert_id();
    }
  }

   public function add_answer($data){
    if ($this->db->insert('polis_answer',$data)) {
      return $this->db->insert_id();
    }
  }

  public function addassessment($data){
    if ($this->db->insert('assessment',$data)) {
      return $this->db->insert_id();
    }
  }

  public function get_assessment_by_id($id){
    $aid = (int) $id;
    if ($aid <= 0) {
      return null;
    }
    $query = $this->db->query(
      "SELECT * FROM assessment WHERE idAssessment = " . $this->db->escape($aid) . " LIMIT 1"
    );
    return $query->row();
  }
}