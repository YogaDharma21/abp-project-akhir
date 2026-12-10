<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['Project_model', 'Team_model']);
  }

  public function index($edit_id = NULL) {
    $raw_division = $this->input->get('division_id', TRUE);
    $division_id  = ($raw_division !== NULL && $raw_division !== '') ? (int) $raw_division : NULL;

    $data['title']        = 'Daftar Proyek';
    $data['menus']        = get_user_menus();
    $data['division_id']  = $division_id;
    $data['divisions']    = $this->Team_model->get_all_divisions();
    $data['projects']     = $this->Project_model->get_all($division_id);
    $data['edit_project'] = ($edit_id && is_manager()) ? $this->Project_model->get_by_id($edit_id) : NULL;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('projects/index', $data);
    $this->load->view('templates/footer');
  }

  public function store() {
    if (!is_manager()) redirect('auth/blocked');

    $payload = $this->_validate_project_input();
    if ($payload === FALSE) {
      redirect('projects');
    }

    $payload['created_by'] = (int) $this->session->userdata('user_id');
    $this->Project_model->insert($payload);
    $this->session->set_flashdata('success', 'Proyek berhasil ditambahkan.');
    redirect('projects');
  }

  public function update($id) {
    if (!is_manager()) redirect('auth/blocked');

    $project = $this->Project_model->get_by_id($id);
    if (!$project) {
      $this->session->set_flashdata('error', 'Proyek tidak ditemukan.');
      redirect('projects');
    }

    $payload = $this->_validate_project_input();
    if ($payload === FALSE) {
      redirect('projects/index/' . (int) $id);
    }

    $this->Project_model->update($id, $payload);
    $this->session->set_flashdata('success', 'Proyek berhasil diperbarui.');
    redirect('projects');
  }

  public function delete($id) {
    if (!is_manager()) redirect('auth/blocked');

    $project = $this->Project_model->get_by_id($id);
    if (!$project) {
      $this->session->set_flashdata('error', 'Proyek tidak ditemukan.');
      redirect('projects');
    }

    $this->Project_model->delete($id);
    $this->session->set_flashdata('success', 'Proyek beserta seluruh tugasnya berhasil dihapus.');
    redirect('projects');
  }

  private function _validate_project_input() {
    $this->form_validation->set_rules('name', 'Nama Proyek', 'required|trim|max_length[150]');
    $this->form_validation->set_rules('division_id', 'Divisi', 'required|integer|greater_than[0]');
    $this->form_validation->set_rules('start_date', 'Tanggal Mulai', 'required|trim');
    $this->form_validation->set_rules('end_date', 'Tanggal Selesai', 'required|trim');
    $this->form_validation->set_rules('status', 'Status', 'required|in_list[belum_mulai,proses,selesai]');
    $this->form_validation->set_rules('description', 'Deskripsi', 'trim');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      return FALSE;
    }

    $division_id = (int) $this->input->post('division_id', TRUE);
    if (!$this->Team_model->get_division($division_id)) {
      $this->session->set_flashdata('error', 'Divisi yang dipilih tidak valid.');
      return FALSE;
    }

    $start_date = $this->input->post('start_date', TRUE);
    $end_date   = $this->input->post('end_date', TRUE);
    if (strtotime($start_date) === FALSE || strtotime($end_date) === FALSE) {
      $this->session->set_flashdata('error', 'Format tanggal proyek tidak valid.');
      return FALSE;
    }
    if (strtotime($end_date) < strtotime($start_date)) {
      $this->session->set_flashdata('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
      return FALSE;
    }

    return [
      'name'        => $this->input->post('name', TRUE),
      'division_id' => $division_id,
      'start_date'  => date('Y-m-d', strtotime($start_date)),
      'end_date'    => date('Y-m-d', strtotime($end_date)),
      'status'      => $this->input->post('status', TRUE),
      'description' => $this->input->post('description', TRUE) ?: NULL
    ];
  }
}
