<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
  public function __construct() {
    parent::__construct();
    check_access();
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

    $data['active_projects'] = $this->db->select("
        p.id, p.name, p.status, p.start_date, p.end_date,
        d.name AS division_name,
        COUNT(t.id) AS total_tasks,
        SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS done_tasks
      ", FALSE)
      ->from('projects p')
      ->join('divisions d', 'p.division_id = d.id', 'left')
      ->join('tasks t', 't.project_id = p.id', 'left')
      ->where('p.status !=', 'selesai')
      ->group_by(['p.id', 'p.name', 'p.status', 'p.start_date', 'p.end_date', 'd.name'])
      ->order_by("FIELD(p.status, 'proses', 'belum_mulai')", '', FALSE)
      ->order_by('p.end_date', 'ASC')
      ->get()->result_array();

    $this->load->view('templates/header', $data);
    $this->load->view('templates/sidebar', $data);
    $this->load->view('templates/topbar', $data);
    $this->load->view('dashboard/index', $data);
    $this->load->view('templates/footer');
  }
}
