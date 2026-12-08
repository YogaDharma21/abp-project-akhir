<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
  public function get_user($email) {
    return $this->db->get_where('users', ['email' => $email])->row_array();
  }

  public function get_roles() {
    return $this->db->get('roles')->result_array();
  }

  public function get_menus() {
    return $this->db->get('menus')->result_array();
  }

  public function toggle_access($role_id, $menu_id) {
    $data = ['role_id' => $role_id, 'menu_id' => $menu_id];
    $cek  = $this->db->get_where('role_access_menu', $data);
    if ($cek->num_rows() < 1) {
      $this->db->insert('role_access_menu', $data);
    } else {
      $this->db->delete('role_access_menu', $data);
    }
  }
}
