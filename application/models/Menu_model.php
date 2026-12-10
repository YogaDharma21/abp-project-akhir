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
    $this->db->insert('menus', $data);
    return $this->db->insert_id();
  }

  public function update($id, $data) {
    return $this->db->where('id', (int) $id)->update('menus', $data);
  }

  public function delete($id) {
    $id = (int) $id;
    $this->db->delete('role_access_menu', ['menu_id' => $id]);
    return $this->db->delete('menus', ['id' => $id]);
  }

  public function get_menu_role_map() {
    $rows = $this->db->get('role_access_menu')->result_array();
    $map  = [];
    foreach ($rows as $row) {
      $map[(int) $row['menu_id']][(int) $row['role_id']] = TRUE;
    }
    return $map;
  }

  public function sync_menu_roles($menu_id, $role_ids) {
    $menu_id = (int) $menu_id;
    $this->db->delete('role_access_menu', ['menu_id' => $menu_id]);

    if (!is_array($role_ids) || empty($role_ids)) {
      return;
    }

    $seen = [];
    foreach ($role_ids as $rid) {
      $rid = (int) $rid;
      if ($rid > 0 && !isset($seen[$rid])) {
        $seen[$rid] = TRUE;
        $this->db->insert('role_access_menu', [
          'role_id' => $rid,
          'menu_id' => $menu_id
        ]);
      }
    }
  }

  public function toggle_menu_role($menu_id, $role_id) {
    $where = [
      'menu_id' => (int) $menu_id,
      'role_id' => (int) $role_id
    ];
    $exists = $this->db->get_where('role_access_menu', $where)->num_rows() > 0;
    if ($exists) {
      $this->db->delete('role_access_menu', $where);
      return FALSE;
    }
    $this->db->insert('role_access_menu', $where);
    return TRUE;
  }
}
