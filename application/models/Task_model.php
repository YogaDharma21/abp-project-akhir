<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Task_model extends CI_Model {
  public function get_by_project($project_id) {
    return $this->db->select('t.*, u.name AS assignee_name, u.division_id, d.name AS division_name, dep.title AS depends_on_title')
      ->from('tasks t')
      ->join('users u', 't.assigned_to = u.id', 'left')
      ->join('divisions d', 'u.division_id = d.id', 'left')
      ->join('tasks dep', 't.depends_on_task_id = dep.id', 'left')
      ->where('t.project_id', (int) $project_id)
      ->order_by('t.position', 'ASC')
      ->order_by('t.id', 'ASC')
      ->get()->result_array();
  }

  public function get_by_id($id) {
    return $this->db->get_where('tasks', ['id' => (int) $id])->row_array();
  }

  public function insert($data) {
    return $this->db->insert('tasks', $data);
  }

  public function update($id, $data) {
    return $this->db->where('id', (int) $id)->update('tasks', $data);
  }

  public function delete($id) {
    $id = (int) $id;
    $this->db->where('depends_on_task_id', $id)->update('tasks', ['depends_on_task_id' => NULL]);
    return $this->db->delete('tasks', ['id' => $id]);
  }

  public function move_status($id, $status) {
    $allowed = ['backlog', 'todo', 'in_progress', 'done'];
    if (!in_array($status, $allowed, TRUE)) {
      return FALSE;
    }

    $id = (int) $id;
    $this->db->set('status', $status);
    if ($status === 'done') {
      $this->db->set('completed_at', 'NOW()', FALSE);
    } else {
      $this->db->set('completed_at', NULL);
    }

    return $this->db->where('id', $id)->update('tasks');
  }

  public function get_division_summary_cards($project_id = NULL) {
    $divisions = $this->db->select('d.id, d.name, COUNT(u.id) AS member_count', FALSE)
      ->from('divisions d')
      ->join('users u', 'u.division_id = d.id', 'left')
      ->group_by(['d.id', 'd.name'])
      ->order_by('d.id', 'ASC')
      ->get()->result_array();

    $this->db->select("
        d.id,
        SUM(CASE WHEN t.status IN ('backlog', 'todo') THEN 1 ELSE 0 END) AS not_done_count,
        SUM(CASE WHEN t.status = 'in_progress' THEN 1 ELSE 0 END) AS in_progress_count,
        SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END) AS done_count,
        COUNT(t.id) AS total_count
      ", FALSE)
      ->from('divisions d')
      ->join('projects p', 'p.division_id = d.id', 'left');

    if ($project_id !== NULL && $project_id !== '') {
      $this->db->join('tasks t', 't.project_id = p.id AND t.project_id = ' . (int) $project_id, 'left');
    } else {
      $this->db->join('tasks t', 't.project_id = p.id', 'left');
    }

    $task_rows = $this->db->group_by('d.id')->get()->result_array();
    $task_map  = [];
    foreach ($task_rows as $row) {
      $task_map[(int) $row['id']] = $row;
    }

    foreach ($divisions as &$div) {
      $agg                      = $task_map[(int) $div['id']] ?? [];
      $div['id']                = (int) $div['id'];
      $div['member_count']      = (int) $div['member_count'];
      $div['not_done_count']    = (int) ($agg['not_done_count'] ?? 0);
      $div['in_progress_count'] = (int) ($agg['in_progress_count'] ?? 0);
      $div['done_count']        = (int) ($agg['done_count'] ?? 0);
      $div['total_count']       = (int) ($agg['total_count'] ?? 0);
    }
    unset($div);

    return $divisions;
  }
}
