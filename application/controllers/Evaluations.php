<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluations extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model('Evaluation_model');
  }

  public function index() {
    $only_user_id = is_manager() ? NULL : (int) $this->session->userdata('user_id');
    $members      = $this->Evaluation_model->get_member_evaluations($only_user_id);

    $summary = [
      'done_tasks'      => 0,
      'on_time_tasks'   => 0,
      'late_tasks'      => 0,
      'attention_count' => 0
    ];

    foreach ($members as $m) {
      $summary['done_tasks']    += (int) $m['done_tasks'];
      $summary['on_time_tasks'] += (int) $m['on_time_tasks'];
      $summary['late_tasks']    += (int) $m['late_tasks'];
      if ($m['work_status'] === 'Perlu Perhatian') {
        $summary['attention_count']++;
      }
    }

    $data['title']   = 'Evaluasi Tim';
    $data['menus']   = get_user_menus();
    $data['members'] = $members;
    $data['summary'] = $summary;

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('evaluations/index', $data);
    $this->load->view('templates/footer');
  }

  public function update_status() {
    if (!is_manager()) {
      $this->_json_response(403, ['ok' => FALSE, 'message' => 'Akses ditolak']);
      return;
    }

    if (strtolower($this->input->method()) !== 'post') {
      $this->_json_response(405, ['ok' => FALSE, 'message' => 'Metode tidak diizinkan']);
      return;
    }

    $user_id     = (int) $this->input->post('user_id', TRUE);
    $work_status = trim((string) $this->input->post('work_status', TRUE));

    if ($user_id <= 0 || !in_array($work_status, Evaluation_model::ALLOWED_WORK_STATUSES, TRUE)) {
      $this->_json_response(400, ['ok' => FALSE, 'message' => 'Status kerja tidak valid']);
      return;
    }

    if (!$this->Evaluation_model->update_work_status($user_id, $work_status)) {
      $this->_json_response(404, ['ok' => FALSE, 'message' => 'Anggota tidak ditemukan']);
      return;
    }

    $this->_json_response(200, [
      'ok'          => TRUE,
      'user_id'     => $user_id,
      'work_status' => $work_status,
      'message'     => 'Status kerja berhasil diperbarui'
    ]);
  }

  public function member_tasks($user_id = NULL) {
    $target_id = (int) $user_id;
    $self_id   = (int) $this->session->userdata('user_id');

    if (!is_manager() && $target_id !== $self_id) {
      $this->_json_response(403, ['ok' => FALSE, 'message' => 'Akses ditolak']);
      return;
    }

    if ($target_id <= 0) {
      $this->_json_response(400, ['ok' => FALSE, 'message' => 'ID anggota tidak valid']);
      return;
    }

    $tasks = $this->Evaluation_model->get_member_tasks($target_id);
    $this->_json_response(200, ['ok' => TRUE, 'tasks' => $tasks]);
  }

  private function _json_response($status_code, $data) {
    $this->output
      ->set_status_header($status_code)
      ->set_content_type('application/json', 'utf-8')
      ->set_output(json_encode($data));
  }
}
