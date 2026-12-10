<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['User_model', 'Role_model']);
  }

  public function index() {
    $user_id  = $this->session->userdata('user_id');
    $user     = $this->User_model->get_by_id($user_id);
    $role     = $user ? $this->Role_model->get_by_id($user['role_id']) : NULL;
    $division = (!empty($user['division_id']))
      ? $this->db->get_where('divisions', ['id' => (int) $user['division_id']])->row_array()
      : NULL;

    $data['title']    = 'Profil Saya';
    $data['menus']    = get_user_menus();
    $data['user']     = $user;
    $data['role']     = $role;
    $data['division'] = $division;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('profile/index', $data);
    $this->load->view('templates/footer');
  }

  public function update_password() {
    $this->form_validation->set_rules('current_password', 'Password Lama', 'required');
    $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[6]');
    $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[new_password]');

    if ($this->form_validation->run() == FALSE) {
      return $this->index();
    }

    $user_id = $this->session->userdata('user_id');
    $user    = $this->User_model->get_by_id($user_id);

    if (!$user || !password_verify($this->input->post('current_password'), $user['password'])) {
      $this->session->set_flashdata('error', 'Password lama tidak sesuai.');
      redirect('profile');
    }

    $this->User_model->update($user_id, [
      'password' => password_hash($this->input->post('new_password'), PASSWORD_BCRYPT)
    ]);

    $this->session->set_flashdata('success', 'Password berhasil diperbarui.');
    redirect('profile');
  }
}
