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

function render_menu_icon($key_or_url) {
  $key   = strtolower(trim((string) $key_or_url, " \t\n\r\0\x0B/"));
  $attrs = 'width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';

  switch ($key) {
    case 'dashboard':
    case 'layout':
      $body = '<rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/>';
      break;
    case 'projects':
    case 'folder':
      $body = '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>';
      break;
    case 'projects/board':
    case 'kanban':
      $body = '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 7v7"/><path d="M12 7v4"/><path d="M16 7v9"/>';
      break;
    case 'teams':
      $body = '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>';
      break;
    case 'evaluations':
    case 'chart':
      $body = '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>';
      break;
    case 'roles':
    case 'shield':
      $body = '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>';
      break;
    case 'users':
    case 'user-cog':
      $body = '<circle cx="9" cy="7" r="4"/><path d="M2 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2"/><circle cx="19" cy="11" r="2"/><path d="M19 7.5V9m0 4v1.5M15.5 11H17m4 0h1.5"/>';
      break;
    case 'menus':
    case 'list':
      $body = '<line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>';
      break;
    case 'profile':
    case 'user':
      $body = '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>';
      break;
    case 'logout':
      $body = '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>';
      break;
    case 'grid':
    default:
      $body = '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>';
      break;
  }

  return '<svg ' . $attrs . '>' . $body . '</svg>';
}
