<?php

/**
* 
*/
class Daftar_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function delete($r){
    $this->db->where("answerID",$r);
    $this->db->delete("klaim_answer");
  }

  public function add($data){
    if ($this->db->insert('daftarpeserta',$data)) {
      return $this->db->insert_id();
    }
  }

  public function update($data,$ID){
    $this->db->set($data);
    $this->db->where("answerID",$ID);
    $this->db->update("klaim_answer");
  }
}