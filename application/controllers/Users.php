<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['User_model', 'Role_model']);
  }

  public function index() {
    $data['title'] = 'Manajemen User';
    $data['menus'] = get_user_menus();
    $data['users'] = $this->User_model->get_all();
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('users/index', $data);
    $this->load->view('templates/footer');
  }

  public function create() {
    $data['title']     = 'Tambah User Baru';
    $data['menus']     = get_user_menus();
    $data['roles']     = $this->Role_model->get_all();
    $data['divisions'] = $this->User_model->get_divisions();
    $data['user']      = NULL;
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('users/form', $data);
    $this->load->view('templates/footer');
  }

  public function store() {
    $this->form_validation->set_rules('name', 'Nama', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
    $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
    if ($this->form_validation->run() == FALSE) return $this->create();
    $this->User_model->insert([
      'name'        => $this->input->post('name', TRUE),
      'email'       => $this->input->post('email', TRUE),
      'password'    => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
      'role_id'     => (int) $this->input->post('role_id', TRUE),
      'division_id' => $this->_resolve_division_id($this->input->post('division_id', TRUE)),
      'is_active'   => (int) $this->input->post('is_active', TRUE)
    ]);
    $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
    redirect('users');
  }

  public function edit($id) {
    $data['title']     = 'Edit User';
    $data['menus']     = get_user_menus();
    $data['roles']     = $this->Role_model->get_all();
    $data['divisions'] = $this->User_model->get_divisions();
    $data['user']      = $this->User_model->get_by_id($id);
    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('users/form', $data);
    $this->load->view('templates/footer');
  }

  public function update($id) {
    $data = [
      'name'        => $this->input->post('name', TRUE),
      'email'       => $this->input->post('email', TRUE),
      'role_id'     => (int) $this->input->post('role_id', TRUE),
      'division_id' => $this->_resolve_division_id($this->input->post('division_id', TRUE)),
      'is_active'   => (int) $this->input->post('is_active', TRUE)
    ];
    if ($this->input->post('password')) {
      $data['password'] = password_hash($this->input->post('password'), PASSWORD_BCRYPT);
    }
    $this->User_model->update($id, $data);
    $this->session->set_flashdata('success', 'Data user berhasil diperbarui.');
    redirect('users');
  }

  public function delete($id) {
    if ($id != $this->session->userdata('user_id')) {
      $this->User_model->delete($id);
      $this->session->set_flashdata('success', 'User berhasil dihapus.');
    }
    redirect('users');
  }

  private function _resolve_division_id($raw_id) {
    if ($raw_id === NULL || $raw_id === '') {
      return NULL;
    }
    $div_id = (int) $raw_id;
    if ($div_id <= 0) {
      return NULL;
    }
    $exists = $this->db->get_where('divisions', ['id' => $div_id])->row_array();
    return $exists ? $div_id : NULL;
  }
}
