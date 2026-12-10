<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['Project_model', 'Team_model', 'Task_model', 'User_model']);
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

  public function board($project_id = NULL) {
    list($project, $all_projects) = $this->_resolve_active_project($project_id);
    $resolved_id = (int) $project['id'];

    $raw_tasks = $this->Task_model->get_by_project($resolved_id);
    $grouped   = [
      'backlog'     => [],
      'todo'        => [],
      'in_progress' => [],
      'done'        => []
    ];
    foreach ($raw_tasks as $task) {
      if (isset($grouped[$task['status']])) {
        $grouped[$task['status']][] = $task;
      }
    }

    $data['title']        = 'Kanban Board - ' . $project['name'];
    $data['menus']        = get_user_menus();
    $data['project']      = $project;
    $data['all_projects'] = $all_projects;
    $data['tasks']        = $grouped;
    $data['all_tasks']    = $raw_tasks;
    $data['users']        = $this->User_model->get_all();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('projects/board', $data);
    $this->load->view('templates/footer');
  }

  public function map($project_id = NULL) {
    list($project, $all_projects) = $this->_resolve_active_project($project_id);
    $resolved_id = (int) $project['id'];

    $data['title']          = 'Map Timeline - ' . $project['name'];
    $data['menus']          = get_user_menus();
    $data['project']        = $project;
    $data['all_projects']   = $all_projects;
    $data['tasks']          = $this->Task_model->get_by_project($resolved_id);
    $data['division_cards'] = $this->Task_model->get_division_summary_cards();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('projects/map', $data);
    $this->load->view('templates/footer');
  }

  private function _resolve_active_project($project_id = NULL) {
    $all_projects = $this->Project_model->get_all();
    if (empty($all_projects)) {
      $this->session->set_flashdata('error', 'Belum ada proyek. Silakan buat proyek terlebih dahulu.');
      redirect('projects');
    }

    $project = NULL;
    if ($project_id !== NULL) {
      $project = $this->Project_model->get_by_id((int) $project_id);
      if (!$project) show_404();
    } else {
      $saved_id = (int) $this->session->userdata('active_project_id');
      if ($saved_id > 0) {
        $project = $this->Project_model->get_by_id($saved_id);
      }
      if (!$project) {
        $project = $all_projects[0];
      }
    }

    $this->session->set_userdata('active_project_id', (int) $project['id']);
    return [$project, $all_projects];
  }

  public function store_task($project_id) {
    if (!is_manager()) redirect('auth/blocked');

    $project = $this->Project_model->get_by_id($project_id);
    if (!$project) show_404();

    $payload = $this->_validate_task_input((int) $project_id);
    if ($payload === FALSE) {
      redirect('projects/board/' . (int) $project_id);
    }

    $existing                = $this->Task_model->get_by_project($project_id);
    $payload['project_id']   = (int) $project_id;
    $payload['position']     = count($existing) + 1;
    $payload['completed_at'] = ($payload['status'] === 'done') ? date('Y-m-d H:i:s') : NULL;

    $this->Task_model->insert($payload);
    $this->session->set_flashdata('success', 'Tugas berhasil ditambahkan.');
    redirect('projects/board/' . (int) $project_id);
  }

  public function update_task($task_id) {
    if (!is_manager()) redirect('auth/blocked');

    $task = $this->Task_model->get_by_id($task_id);
    if (!$task) {
      $this->session->set_flashdata('error', 'Tugas tidak ditemukan.');
      redirect('projects');
    }

    $payload = $this->_validate_task_input((int) $task['project_id'], (int) $task_id);
    if ($payload === FALSE) {
      redirect('projects/board/' . (int) $task['project_id']);
    }

    if ($payload['status'] === 'done') {
      $payload['completed_at'] = $task['completed_at'] ?: date('Y-m-d H:i:s');
    } else {
      $payload['completed_at'] = NULL;
    }

    $this->Task_model->update($task_id, $payload);
    $this->session->set_flashdata('success', 'Tugas berhasil diperbarui.');
    redirect('projects/board/' . (int) $task['project_id']);
  }

  public function delete_task($task_id) {
    if (!is_manager()) redirect('auth/blocked');

    $task = $this->Task_model->get_by_id($task_id);
    if (!$task) {
      $this->session->set_flashdata('error', 'Tugas tidak ditemukan.');
      redirect('projects');
    }

    $this->Task_model->delete($task_id);
    $this->session->set_flashdata('success', 'Tugas berhasil dihapus.');
    redirect('projects/board/' . (int) $task['project_id']);
  }

  public function move_task() {
    if (strtoupper($this->input->method(TRUE)) !== 'POST') {
      $this->_json_response(405, ['ok' => FALSE, 'message' => 'Method tidak diizinkan']);
      return;
    }

    $task_id = (int) $this->input->post('task_id', TRUE);
    $status  = trim((string) $this->input->post('status', TRUE));

    $task = $this->Task_model->get_by_id($task_id);
    if (!$task) {
      $this->_json_response(404, ['ok' => FALSE, 'message' => 'Tugas tidak ditemukan']);
      return;
    }

    if (!is_manager() && (int) $task['assigned_to'] !== (int) $this->session->userdata('user_id')) {
      $this->_json_response(403, ['ok' => FALSE, 'message' => 'Akses ditolak']);
      return;
    }

    $allowed = ['backlog', 'todo', 'in_progress', 'done'];
    if (!in_array($status, $allowed, TRUE)) {
      $this->_json_response(400, ['ok' => FALSE, 'message' => 'Status tidak valid']);
      return;
    }

    $this->Task_model->move_status($task_id, $status);
    $this->_json_response(200, ['ok' => TRUE, 'task_id' => $task_id, 'status' => $status]);
  }

  private function _json_response($status_code, $data) {
    $this->output
      ->set_status_header($status_code)
      ->set_content_type('application/json', 'utf-8')
      ->set_output(json_encode($data));
  }

  private function _validate_task_input($project_id, $task_id = NULL) {
    $this->form_validation->set_rules('title', 'Judul Tugas', 'required|trim|max_length[150]');
    $this->form_validation->set_rules('status', 'Status', 'required|in_list[backlog,todo,in_progress,done]');
    $this->form_validation->set_rules('description', 'Deskripsi', 'trim');

    if ($this->form_validation->run() == FALSE) {
      $this->session->set_flashdata('error', trim(strip_tags(validation_errors(' ', ' '))));
      return FALSE;
    }

    $raw_assignee = $this->input->post('assigned_to', TRUE);
    $assigned_to  = ($raw_assignee !== NULL && $raw_assignee !== '') ? (int) $raw_assignee : NULL;
    if ($assigned_to !== NULL && !$this->User_model->get_by_id($assigned_to)) {
      $this->session->set_flashdata('error', 'Pelaksana tugas tidak valid.');
      return FALSE;
    }

    $raw_dep    = $this->input->post('depends_on_task_id', TRUE);
    $depends_on = ($raw_dep !== NULL && $raw_dep !== '') ? (int) $raw_dep : NULL;
    if ($depends_on !== NULL) {
      if ($task_id !== NULL && $depends_on === (int) $task_id) {
        $this->session->set_flashdata('error', 'Tugas tidak dapat bergantung pada dirinya sendiri.');
        return FALSE;
      }
      $dep_task = $this->Task_model->get_by_id($depends_on);
      if (!$dep_task || (int) $dep_task['project_id'] !== (int) $project_id) {
        $this->session->set_flashdata('error', 'Tugas dependensi tidak valid.');
        return FALSE;
      }
    }

    $raw_start = trim((string) $this->input->post('start_at', TRUE));
    $raw_due   = trim((string) $this->input->post('due_date', TRUE));
    $start_at  = NULL;
    $due_date  = NULL;

    if ($raw_start !== '') {
      $ts = strtotime($raw_start);
      if ($ts === FALSE) {
        $this->session->set_flashdata('error', 'Format waktu mulai tidak valid.');
        return FALSE;
      }
      $start_at = date('Y-m-d H:i:s', $ts);
    }

    if ($raw_due !== '') {
      $ts = strtotime($raw_due);
      if ($ts === FALSE) {
        $this->session->set_flashdata('error', 'Format tenggat tugas tidak valid.');
        return FALSE;
      }
      $due_date = date('Y-m-d H:i:s', $ts);
    }

    if ($start_at !== NULL && $due_date !== NULL && strtotime($due_date) < strtotime($start_at)) {
      $this->session->set_flashdata('error', 'Tenggat tugas tidak boleh lebih awal dari waktu mulai.');
      return FALSE;
    }

    return [
      'title'              => $this->input->post('title', TRUE),
      'description'        => $this->input->post('description', TRUE) ?: NULL,
      'assigned_to'        => $assigned_to,
      'depends_on_task_id' => $depends_on,
      'status'             => $this->input->post('status', TRUE),
      'start_at'           => $start_at,
      'due_date'           => $due_date
    ];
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
