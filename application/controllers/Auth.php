<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
  public function __construct() {
    parent::__construct();
    $this->load->model('Auth_model');
  }

  public function index() {
    if ($this->session->userdata('email')) redirect('dashboard');
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required');
    if ($this->form_validation->run() == FALSE) {
      $this->load->view('auth/login');
    } else {
      $this->_login();
    }
  }

  private function _login() {
    $user = $this->Auth_model->get_user($this->input->post('email', TRUE));
    if ($user && password_verify($this->input->post('password'), $user['password'])) {
      if ($user['is_active'] == 0) {
        $this->session->set_flashdata('error', 'Akun Anda sedang dinonaktifkan oleh Administrator');
        redirect('auth');
      }
      $this->session->set_userdata([
        'user_id' => $user['id'],
        'name'    => $user['name'],
        'email'   => $user['email'],
        'role_id' => $user['role_id']
      ]);
      redirect('dashboard');
    }
    $this->session->set_flashdata('error', 'Email atau password salah!');
    redirect('auth');
  }

  /* Dinonaktifkan demi keamanan setelah seeding awal (Bab 7.1)
  public function seed() {
    $this->db->insert_batch('users', [
      ['name' => 'Super Admin', 'email' => 'admin@mail.com',
       'password' => password_hash('admin123', PASSWORD_BCRYPT), 'role_id' => 1],
      ['name' => 'Staf Operator', 'email' => 'operator@mail.com',
       'password' => password_hash('operator123', PASSWORD_BCRYPT), 'role_id' => 2]
    ]);
    echo 'Akun demo berhasil dibuat!';
  }
  */

  public function logout() {
    $this->session->sess_destroy();
    redirect('auth');
  }

  public function blocked() {
    show_error('Anda tidak memiliki izin akses.', 403, '403 - Akses Ditolak');
  }
}
