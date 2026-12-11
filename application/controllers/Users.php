<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['User_model', 'Role_model']);
  }

  public function index() {
    $data['title']     = 'Manajemen User';
    $data['menus']     = get_user_menus();
    $data['users']     = $this->User_model->get_all();
    $data['roles']     = $this->Role_model->get_all();
    $data['divisions'] = $this->User_model->get_divisions();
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
    $this->form_validation->set_rules('name', 'Nama', 'required|trim|max_length[100]');
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
    $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
    $this->form_validation->set_rules('role_id', 'Role', 'required|integer|greater_than[0]');
    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('users');
    }

    $role_id = (int) $this->input->post('role_id', TRUE);
    if (!$this->Role_model->get_by_id($role_id)) {
      $this->session->set_flashdata('error', 'Role tidak valid.');
      redirect('users');
    }

    $this->User_model->insert([
      'name'        => $this->input->post('name', TRUE),
      'email'       => strtolower(trim((string) $this->input->post('email', TRUE))),
      'password'    => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
      'role_id'     => $role_id,
      'division_id' => $this->_resolve_division_id($this->input->post('division_id', TRUE)),
      'is_active'   => $this->input->post('is_active', TRUE) ? 1 : 0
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
    $id   = (int) $id;
    $user = $this->User_model->get_by_id($id);
    if (!$user) {
      $this->session->set_flashdata('error', 'User tidak ditemukan.');
      redirect('users');
    }

    $this->form_validation->set_rules('name', 'Nama', 'required|trim|max_length[100]');
    $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
    $this->form_validation->set_rules('role_id', 'Role', 'required|integer|greater_than[0]');
    if ((string) $this->input->post('password') !== '') {
      $this->form_validation->set_rules('password', 'Password', 'min_length[6]');
    }

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('users');
    }

    $email = strtolower(trim((string) $this->input->post('email', TRUE)));
    $dup   = $this->db->where('email', $email)->where('id !=', $id)->get('users')->row_array();
    if ($dup) {
      $this->session->set_flashdata('error', 'Email sudah digunakan oleh user lain.');
      redirect('users');
    }

    $role_id = (int) $this->input->post('role_id', TRUE);
    if (!$this->Role_model->get_by_id($role_id)) {
      $this->session->set_flashdata('error', 'Role tidak valid.');
      redirect('users');
    }

    $data = [
      'name'        => $this->input->post('name', TRUE),
      'email'       => $email,
      'role_id'     => $role_id,
      'division_id' => $this->_resolve_division_id($this->input->post('division_id', TRUE)),
      'is_active'   => $this->input->post('is_active', TRUE) ? 1 : 0
    ];
    if ((string) $this->input->post('password') !== '') {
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
