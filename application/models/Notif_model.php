<?php

/**
* 
*/
class Notif_model extends CI_Model
{
  
  function __construct()
  {
    # code...
    parent::__construct(); 
  }

  public function get_all_notifs($userID, $state, $keyword, $page){
    $page = ($page == "") ? "0" : $page;
    $pageNum = $page * $this->config->item("item_per_page");
    $query = $this->db->query("SELECT n.*, u.employee_name from notification AS n
                   JOIN user_web AS u ON n.userID = u.userID
                   WHERE (notifTitle LIKE ".$this->db->escape("%".$keyword."%")." OR notifDesc LIKE ".$this->db->escape("%".$keyword."%").") AND notifRead LIKE ".$this->db->escape($state."%")." AND n.userID = ".$this->db->escape($userID)."
                   ORDER BY notifDt DESC
                   LIMIT ".$page.",".$this->config->item("item_per_page"));
    $result = $query->result();
    foreach($result as $row) {
      $this->db->query("UPDATE notification SET notifRead = 1
                WHERE notifID = ".$this->db->escape($row->notifID));
    }

    return $result;
  }


  public function get_list_notifs($userID){
    $query = $this->db->query("SELECT n.*, u.employee_name from notification AS n
                   JOIN user_web AS u ON n.userID = u.userID
                   WHERE n.userID = ".$this->db->escape($userID)."
                   ORDER BY notifDt DESC");
    $result = $query->result();
    foreach($result as $row) {
      $this->db->query("UPDATE notification SET notifRead = 1
                WHERE notifID = ".$this->db->escape($row->notifID));
    }

    return $result;
  }

  public function get_count_notifs($userID, $state, $keyword){
    $query = $this->db->query("SELECT COUNT(n.notifID) AS jumlah from notification AS n
                   JOIN user_web AS u ON n.userID = u.userID
                   WHERE (notifTitle LIKE ".$this->db->escape("%".$keyword."%")." OR notifDesc LIKE ".$this->db->escape("%".$keyword."%").") AND notifRead LIKE ".$this->db->escape($state."%")." AND n.userID = ".$this->db->escape($userID));
    return $query->row() != null ? $query->row()->jumlah : 0;
  }

  public function update($data,$ID){
    $this->db->set($data);
    $this->db->where("notifID",$ID);
    $this->db->update("notification");
  }

  public function add($data) {
    $this->db->insert("notification", $data);
  }
}