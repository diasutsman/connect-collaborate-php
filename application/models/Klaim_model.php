<?php

/**
* 
*/
class Klaim_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_klaim_answers($userID){
    $query = $this->db->query("SELECT * FROM klaim_answer
                               WHERE userID = ".$this->db->escape($userID)); 
    return $query->result();
  }

  public function get_one_klaim_answers($answerID){
    $query = $this->db->query("SELECT * FROM klaim_answer
                               WHERE answerID = ".$this->db->escape($answerID)); 
    return $query->row();
  }

  public function delete($r){
    $this->db->where("answerID",$r);
    $this->db->delete("klaim_answer");
  }

  public function add($data){
    if ($this->db->insert('klaim_answer',$data)) {
      return $this->db->insert_id();
    }
  }

  public function update($data,$ID){
    $this->db->set($data);
    $this->db->where("answerID",$ID);
    $this->db->update("klaim_answer");
  }
}