<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project_model extends CI_Model {
  public function get_all($division_id = NULL) {
    $this->db->select("
        p.id, p.division_id, p.name, p.description, p.status, p.start_date, p.end_date, p.created_by, p.created_at,
        d.name AS division_name,
        COUNT(t.id) AS total_tasks,
        SUM(CASE WHEN t.status IN ('backlog', 'todo') THEN 1 ELSE 0 END) AS not_done_count,
        SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_count,
        SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS done_count
      ", FALSE)
      ->from('projects p')
      ->join('divisions d', 'p.division_id = d.id', 'left')
      ->join('tasks t', 't.project_id = p.id', 'left');

    if ($division_id !== NULL && $division_id !== '') {
      $this->db->where('p.division_id', (int) $division_id);
    }

    return $this->db->group_by([
        'p.id', 'p.division_id', 'p.name', 'p.description', 'p.status',
        'p.start_date', 'p.end_date', 'p.created_by', 'p.created_at', 'd.name'
      ])
      ->order_by("FIELD(p.status, 'proses', 'belum_mulai', 'selesai')", '', FALSE)
      ->order_by('p.end_date', 'ASC')
      ->order_by('p.id', 'DESC')
      ->get()->result_array();
  }

  public function get_by_id($id) {
    return $this->db->get_where('projects', ['id' => (int) $id])->row_array();
  }

  public function insert($data) {
    return $this->db->insert('projects', $data);
  }

  public function update($id, $data) {
    return $this->db->where('id', (int) $id)->update('projects', $data);
  }

  public function delete($id) {
    $id = (int) $id;
    $this->db->delete('tasks', ['project_id' => $id]);
    return $this->db->delete('projects', ['id' => $id]);
  }
}
