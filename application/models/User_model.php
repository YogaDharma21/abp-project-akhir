<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
  public function get_all() {
    return $this->db->select('u.*, r.role_name, d.name AS division_name')
      ->from('users u')
      ->join('roles r', 'u.role_id = r.id', 'left')
      ->join('divisions d', 'u.division_id = d.id', 'left')
      ->order_by('u.id', 'DESC')
      ->get()->result_array();
  }

  public function get_divisions() {
    return $this->db->order_by('id', 'ASC')->get('divisions')->result_array();
  }

  public function get_by_id($id) {
    return $this->db->get_where('users', ['id' => $id])->row_array();
  }

  public function insert($data) {
    return $this->db->insert('users', $data);
  }

  public function update($id, $data) {
    return $this->db->where('id', $id)->update('users', $data);
  }

  public function delete($id) {
    return $this->db->delete('users', ['id' => $id]);
  }
}
