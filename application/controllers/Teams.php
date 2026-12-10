<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Teams extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model('Team_model');
  }

  public function index($edit_id = NULL) {
    $data['title']         = 'Divisi & Tim';
    $data['menus']         = get_user_menus();
    $data['divisions']     = $this->Team_model->get_all_divisions();
    $data['members']       = $this->Team_model->get_members_with_workload();
    $data['edit_division'] = ($edit_id && is_manager()) ? $this->Team_model->get_division($edit_id) : NULL;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('teams/index', $data);
    $this->load->view('templates/footer');
  }

  public function store() {
    if (!is_manager()) redirect('auth/blocked');

    $this->form_validation->set_rules('name', 'Nama Divisi', 'required|trim|max_length[100]');
    $this->form_validation->set_rules('description', 'Deskripsi', 'trim');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('teams');
    }

    $this->Team_model->insert_division([
      'name'        => $this->input->post('name', TRUE),
      'description' => $this->input->post('description', TRUE) ?: NULL
    ]);
    $this->session->set_flashdata('success', 'Divisi berhasil ditambahkan.');
    redirect('teams');
  }

  public function update($id) {
    if (!is_manager()) redirect('auth/blocked');

    $division = $this->Team_model->get_division($id);
    if (!$division) {
      $this->session->set_flashdata('error', 'Divisi tidak ditemukan.');
      redirect('teams');
    }

    $this->form_validation->set_rules('name', 'Nama Divisi', 'required|trim|max_length[100]');
    $this->form_validation->set_rules('description', 'Deskripsi', 'trim');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      redirect('teams/index/' . (int) $id);
    }

    $this->Team_model->update_division($id, [
      'name'        => $this->input->post('name', TRUE),
      'description' => $this->input->post('description', TRUE) ?: NULL
    ]);
    $this->session->set_flashdata('success', 'Divisi berhasil diperbarui.');
    redirect('teams');
  }

  public function delete($id) {
    if (!is_manager()) redirect('auth/blocked');

    $division = $this->Team_model->get_division($id);
    if (!$division) {
      $this->session->set_flashdata('error', 'Divisi tidak ditemukan.');
      redirect('teams');
    }

    if ($this->Team_model->delete_division($id)) {
      $this->session->set_flashdata('success', 'Divisi berhasil dihapus.');
    } else {
      $this->session->set_flashdata('error', 'Divisi tidak dapat dihapus karena masih memiliki proyek terkait.');
    }
    redirect('teams');
  }

  public function assign_member() {
    if (!is_manager()) redirect('auth/blocked');

    $this->form_validation->set_rules('user_id', 'Anggota', 'required|integer|greater_than[0]');
    $this->form_validation->set_rules('division_id', 'Divisi', 'integer');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', 'Input penugasan divisi tidak valid.');
      redirect('teams');
    }

    $user_id     = (int) $this->input->post('user_id', TRUE);
    $division_id = $this->input->post('division_id', TRUE);

    if ($division_id !== '' && $division_id !== NULL && !$this->Team_model->get_division($division_id)) {
      $this->session->set_flashdata('error', 'Divisi tujuan tidak ditemukan.');
      redirect('teams');
    }

    $this->Team_model->assign_division($user_id, $division_id);
    $this->session->set_flashdata('success', 'Divisi anggota berhasil diperbarui.');
    redirect('teams');
  }
}
