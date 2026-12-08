<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {
  public function get_all() {
    return $this->db->order_by('id', 'ASC')->get('menus')->result_array();
  }

  public function get_by_id($id) {
    return $this->db->get_where('menus', ['id' => $id])->row_array();
  }

  public function insert($data) {
    return $this->db->insert('menus', $data);
  }

  public function update($id, $data) {
    return $this->db->where('id', $id)->update('menus', $data);
  }

  public function delete($id) {
    $this->db->delete('role_access_menu', ['menu_id' => $id]);
    return $this->db->delete('menus', ['id' => $id]);
  }
}
