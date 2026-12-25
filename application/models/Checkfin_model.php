<?php

/**
* 
*/
class Checkfin_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_checkfin_requests($userID){
    $query = $this->db->query("SELECT * FROM checkfin_answer
                               WHERE userID = ".$this->db->escape($userID)); 
    return $query->result();
  }

  public function get_top_checkfin_requests($userID){
    $query = $this->db->query("SELECT * FROM checkfin_answer
                               WHERE userID = ".$this->db->escape($userID)."
                               ORDER BY last_update DESC
                               LIMIT 2"); 
    return $query->result();
  }

  public function get_one_checkfin_requests($answerID){
    $query = $this->db->query("SELECT * FROM checkfin_answer
                               WHERE answerID = ".$this->db->escape($answerID)); 
    return $query->row();
  }

  public function delete($r){
    $this->db->where("answerID",$r);
    $this->db->delete("checkfin_answer");
  }

  public function add($data){
    if ($this->db->insert('checkfin_answer',$data)) {
      return $this->db->insert_id();
    }
  }

  public function add_table($table, $data){
    if ($this->db->insert($table, $data)) {
      return $this->db->insert_id();
    }
  }
}