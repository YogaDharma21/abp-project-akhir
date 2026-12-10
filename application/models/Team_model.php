<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Team_model extends CI_Model {
  public function get_all_divisions() {
    return $this->db->select('d.id, d.name, d.description, d.created_at, COUNT(DISTINCT u.id) AS member_count, COUNT(DISTINCT p.id) AS project_count', FALSE)
      ->from('divisions d')
      ->join('users u', 'u.division_id = d.id', 'left')
      ->join('projects p', 'p.division_id = d.id', 'left')
      ->group_by(['d.id', 'd.name', 'd.description', 'd.created_at'])
      ->order_by('d.id', 'ASC')
      ->get()->result_array();
  }

  public function get_division($id) {
    return $this->db->get_where('divisions', ['id' => (int) $id])->row_array();
  }

  public function insert_division($data) {
    return $this->db->insert('divisions', $data);
  }

  public function update_division($id, $data) {
    return $this->db->where('id', (int) $id)->update('divisions', $data);
  }

  public function delete_division($id) {
    $id = (int) $id;
    $project_count = $this->db->where('division_id', $id)->count_all_results('projects');
    if ($project_count > 0) {
      return FALSE;
    }

    $this->db->where('division_id', $id)->update('users', ['division_id' => NULL]);
    return $this->db->delete('divisions', ['id' => $id]);
  }

  public function get_members_with_workload() {
    return $this->db->select("
        u.id, u.name, u.email, u.role_id, u.division_id, u.work_status, u.is_active,
        r.role_name, d.name AS division_name,
        SUM(CASE WHEN t.id IS NOT NULL AND t.status != 'done' THEN 1 ELSE 0 END) AS active_tasks,
        SUM(CASE WHEN t.id IS NOT NULL AND t.status = 'done' THEN 1 ELSE 0 END) AS done_tasks
      ", FALSE)
      ->from('users u')
      ->join('roles r', 'u.role_id = r.id', 'left')
      ->join('divisions d', 'u.division_id = d.id', 'left')
      ->join('tasks t', 't.assigned_to = u.id', 'left')
      ->group_by(['u.id', 'u.name', 'u.email', 'u.role_id', 'u.division_id', 'u.work_status', 'u.is_active', 'r.role_name', 'd.name'])
      ->order_by('u.role_id', 'ASC')
      ->order_by('u.name', 'ASC')
      ->get()->result_array();
  }

  public function assign_division($user_id, $division_id) {
    $division_value = ($division_id === '' || $division_id === NULL || (int) $division_id === 0)
      ? NULL
      : (int) $division_id;

    return $this->db->where('id', (int) $user_id)->update('users', [
      'division_id' => $division_value
    ]);
  }
}
