<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function check_access() {
  $ci = get_instance();
  if (!$ci->session->userdata('email')) redirect('auth');

  $role_id = $ci->session->userdata('role_id');
  $url     = strtolower($ci->uri->segment(1));
  $menu    = $ci->db->get_where('menus', ['url' => $url])->row_array();

  if ($menu) {
    $access = $ci->db->get_where('role_access_menu', [
      'role_id' => $role_id,
      'menu_id' => $menu['id']
    ]);
    if ($access->num_rows() < 1) redirect('auth/blocked');
  }
}

function get_user_menus() {
  $ci = get_instance();
  $role_id = $ci->session->userdata('role_id');
  return $ci->db->select('m.*')
    ->from('menus m')
    ->join('role_access_menu ram', 'm.id = ram.menu_id')
    ->where(['ram.role_id' => $role_id, 'm.is_active' => 1])
    ->order_by('m.id', 'ASC')
    ->get()->result_array();
}

function has_access($role_id, $menu_id) {
  $ci = get_instance();
  return $ci->db->get_where('role_access_menu', [
    'role_id' => $role_id,
    'menu_id' => $menu_id
  ])->num_rows() > 0;
}

function is_admin() {
  $ci = get_instance();
  return (int) $ci->session->userdata('role_id') === 1;
}

function is_manager() {
  $ci = get_instance();
  return in_array((int) $ci->session->userdata('role_id'), [1, 2], true);
}
