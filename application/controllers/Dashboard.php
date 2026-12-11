<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
    $this->load->model(['Project_model', 'Task_model']);
  }

  public function index() {
    $data['title'] = 'Dashboard';
    $data['menus'] = get_user_menus();

    $task_summary = $this->db->select("
        COUNT(id) AS total_tasks,
        SUM(CASE WHEN status != 'done' THEN 1 ELSE 0 END) AS active_tasks,
        SUM(CASE WHEN status = 'done' THEN 1 ELSE 0 END) AS completed_tasks,
        SUM(CASE WHEN status = 'done' AND completed_at IS NOT NULL AND due_date IS NOT NULL AND completed_at <= due_date THEN 1 ELSE 0 END) AS on_time_tasks,
        SUM(CASE WHEN status = 'done' OR (due_date IS NOT NULL AND due_date < NOW()) THEN 1 ELSE 0 END) AS evaluated_tasks
      ", FALSE)->get('tasks')->row_array();

    $evaluated = (int) ($task_summary['evaluated_tasks'] ?? 0);
    $on_time   = (int) ($task_summary['on_time_tasks'] ?? 0);

    $data['stats'] = [
      'total_projects'    => (int) $this->db->count_all('projects'),
      'active_tasks'      => (int) ($task_summary['active_tasks'] ?? 0),
      'completed_tasks'   => (int) ($task_summary['completed_tasks'] ?? 0),
      'deadline_accuracy' => $evaluated > 0 ? round(($on_time / $evaluated) * 100, 1) : 100
    ];

    $all_projects     = $this->Project_model->get_all();
    $selected_project = NULL;

    if (!empty($all_projects)) {
      $raw_pid = $this->input->get('project_id', TRUE);
      $pid     = ($raw_pid !== NULL && $raw_pid !== '') ? (int) $raw_pid : 0;

      if ($pid > 0) {
        $selected_project = $this->Project_model->get_by_id($pid);
      }
      if (!$selected_project) {
        $saved_id = (int) $this->session->userdata('active_project_id');
        if ($saved_id > 0) {
          $selected_project = $this->Project_model->get_by_id($saved_id);
        }
      }
      if (!$selected_project) {
        $selected_project = $all_projects[0];
      }

      $this->session->set_userdata('active_project_id', (int) $selected_project['id']);
    }

    $data['all_projects']     = $all_projects;
    $data['selected_project'] = $selected_project;
    $data['tasks']            = $selected_project ? $this->Task_model->get_by_project((int) $selected_project['id']) : [];
    $data['division_cards']   = $this->Task_model->get_division_summary_cards();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('dashboard/index', $data);
    $this->load->view('templates/footer');
  }
}
