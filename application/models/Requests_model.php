<?php

/**
* 
*/
class Requests_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_hadiah_requests($userID){
    $query = $this->db->query("SELECT hr.*, COALESCE(h.hadiahNm, '') AS hadiahNm FROM hadiah_requests AS hr
                               LEFT JOIN hadiah AS h ON hr.hadiahID = h.hadiahID  
                               WHERE active = 1 AND hr.userID = ".$this->db->escape($userID)); 
    return $query->result();
  }

  public function delete($r){
    $this->db->where("requestID",$r);
    $this->db->delete("hadiah_requests");
  }

  public function add($data){
    if ($this->db->insert('hadiah_requests',$data)) {
      return $this->db->insert_id();
    }
  }
}