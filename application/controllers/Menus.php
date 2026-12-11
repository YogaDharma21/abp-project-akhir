<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menus extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    if (!is_admin()) redirect('auth/blocked');
    $this->load->model(['Menu_model', 'Role_model']);
  }

  public function index($edit_id = NULL) {
    $data['title']         = 'Manajemen Menu';
    $data['menus']         = get_user_menus();
    $data['all_menus']     = $this->Menu_model->get_all();
    $data['roles']         = $this->Role_model->get_all();
    $data['menu_role_map'] = $this->Menu_model->get_menu_role_map();
    $data['edit_menu']     = $edit_id ? $this->Menu_model->get_by_id($edit_id) : NULL;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('menus/index', $data);
    $this->load->view('templates/footer');
  }

  public function store() {
    $this->form_validation->set_rules('title', 'Nama Menu', 'required|trim|max_length[50]');
    $this->form_validation->set_rules('url', 'Segmen URL', 'required|trim|max_length[50]|regex_match[/^[a-z0-9_\/-]+$/i]');
    $this->form_validation->set_rules('section', 'Bagian Sidebar', 'required|in_list[Proyek,Tim & Kinerja,Administrasi,Akun]');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('menus');
    }

    $url     = strtolower(trim((string) $this->input->post('url', TRUE), '/'));
    $icon    = preg_replace('/[^a-z0-9-]/i', '', trim((string) $this->input->post('icon', TRUE)));
    $menu_id = $this->Menu_model->insert([
      'title'     => $this->input->post('title', TRUE),
      'url'       => $url,
      'icon'      => $icon !== '' ? $icon : '',
      'section'   => $this->input->post('section', TRUE),
      'is_active' => $this->input->post('is_active', TRUE) ? 1 : 0
    ]);

    $role_ids = $this->input->post('role_ids', TRUE);
    $this->Menu_model->sync_menu_roles($menu_id, is_array($role_ids) ? $role_ids : []);

    $this->session->set_flashdata('success', 'Menu berhasil ditambahkan.');
    redirect('menus');
  }

  public function update($id) {
    $id   = (int) $id;
    $menu = $this->Menu_model->get_by_id($id);
    if (!$menu) {
      $this->session->set_flashdata('error', 'Menu tidak ditemukan.');
      redirect('menus');
    }

    $this->form_validation->set_rules('title', 'Nama Menu', 'required|trim|max_length[50]');
    $this->form_validation->set_rules('url', 'Segmen URL', 'required|trim|max_length[50]|regex_match[/^[a-z0-9_\/-]+$/i]');
    $this->form_validation->set_rules('section', 'Bagian Sidebar', 'required|in_list[Proyek,Tim & Kinerja,Administrasi,Akun]');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('menus');
    }

    $url  = strtolower(trim((string) $this->input->post('url', TRUE), '/'));
    $icon = preg_replace('/[^a-z0-9-]/i', '', trim((string) $this->input->post('icon', TRUE)));

    $this->Menu_model->update($id, [
      'title'     => $this->input->post('title', TRUE),
      'url'       => $url,
      'icon'      => $icon !== '' ? $icon : '',
      'section'   => $this->input->post('section', TRUE),
      'is_active' => $this->input->post('is_active', TRUE) ? 1 : 0
    ]);

    $role_ids = $this->input->post('role_ids', TRUE);
    $role_ids = is_array($role_ids) ? $role_ids : [];
    if (in_array($menu['url'], ['menus', 'roles'], TRUE) && !in_array('1', $role_ids, FALSE)) {
      $role_ids[] = 1;
    }
    $this->Menu_model->sync_menu_roles($id, $role_ids);

    $this->session->set_flashdata('success', 'Menu berhasil diperbarui.');
    redirect('menus');
  }

  public function toggle_role($menu_id, $role_id) {
    $menu_id = (int) $menu_id;
    $role_id = (int) $role_id;
    $menu    = $this->Menu_model->get_by_id($menu_id);
    $role    = $this->Role_model->get_by_id($role_id);

    if (!$menu || !$role) {
      $this->session->set_flashdata('error', 'Menu atau role tidak ditemukan.');
      redirect('menus');
    }

    if ($role_id === 1 && in_array($menu['url'], ['menus', 'roles'], TRUE)) {
      $this->session->set_flashdata('error', 'Akses Administrator ke menu ini tidak dapat dinonaktifkan.');
      redirect('menus');
    }

    $this->Menu_model->toggle_menu_role($menu_id, $role_id);
    $this->session->set_flashdata('success', 'Hak akses role berhasil diperbarui.');
    redirect('menus');
  }

  public function delete($id) {
    $menu = $this->Menu_model->get_by_id((int) $id);
    if (!$menu) {
      $this->session->set_flashdata('error', 'Menu tidak ditemukan.');
      redirect('menus');
    }
    if (in_array($menu['url'], ['menus', 'roles'], TRUE)) {
      $this->session->set_flashdata('error', 'Menu inti RBAC tidak dapat dihapus.');
      redirect('menus');
    }
    $this->Menu_model->delete((int) $id);
    $this->session->set_flashdata('success', 'Menu berhasil dihapus.');
    redirect('menus');
  }
}
