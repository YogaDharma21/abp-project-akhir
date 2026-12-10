<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Evaluation_model extends CI_Model {
  const ALLOWED_WORK_STATUSES = ['Sangat Baik', 'Baik', 'Perlu Perhatian'];

  public function get_member_evaluations($only_user_id = NULL) {
    $this->db->select("
      u.id,
      u.name,
      u.email,
      r.role_name,
      d.name AS division_name,
      u.work_status,
      COUNT(t.id) AS total_tasks,
      COALESCE(SUM(CASE WHEN t.status = 'done' THEN 1 ELSE 0 END), 0) AS done_tasks,
      COALESCE(SUM(CASE WHEN (t.status = 'done' AND t.completed_at <= t.due_date) OR (t.status != 'done' AND t.due_date >= NOW()) THEN 1 ELSE 0 END), 0) AS on_time_tasks,
      COALESCE(SUM(CASE WHEN (t.status = 'done' AND t.completed_at > t.due_date) OR (t.status != 'done' AND t.due_date < NOW()) THEN 1 ELSE 0 END), 0) AS late_tasks
    ", FALSE)
      ->from('users u')
      ->join('roles r', 'u.role_id = r.id', 'left')
      ->join('divisions d', 'u.division_id = d.id', 'left')
      ->join('tasks t', 't.assigned_to = u.id', 'left')
      ->where('u.is_active', 1);

    if ($only_user_id !== NULL) {
      $this->db->where('u.id', (int) $only_user_id);
    }

    $rows = $this->db
      ->group_by(['u.id', 'u.name', 'u.email', 'r.role_name', 'd.name', 'u.work_status'])
      ->order_by('u.id', 'ASC')
      ->get()
      ->result_array();

    foreach ($rows as &$row) {
      $row['id']            = (int) $row['id'];
      $row['total_tasks']   = (int) $row['total_tasks'];
      $row['done_tasks']    = (int) $row['done_tasks'];
      $row['on_time_tasks'] = (int) $row['on_time_tasks'];
      $row['late_tasks']    = (int) $row['late_tasks'];
    }
    unset($row);

    return $rows;
  }

  public function update_work_status($user_id, $work_status) {
    $user_id = (int) $user_id;
    if ($user_id <= 0 || !in_array($work_status, self::ALLOWED_WORK_STATUSES, TRUE)) {
      return FALSE;
    }

    $user = $this->db->get_where('users', ['id' => $user_id, 'is_active' => 1])->row_array();
    if (!$user) {
      return FALSE;
    }

    return $this->db->where('id', $user_id)->update('users', ['work_status' => $work_status]);
  }

  public function get_member_tasks($user_id) {
    $rows = $this->db->select("
      t.id,
      t.title,
      p.name AS project_name,
      t.status,
      t.due_date,
      t.completed_at,
      CASE
        WHEN (t.status = 'done' AND t.completed_at > t.due_date)
          OR (t.status != 'done' AND t.due_date < NOW())
        THEN 1
        ELSE 0
      END AS is_late
    ", FALSE)
      ->from('tasks t')
      ->join('projects p', 't.project_id = p.id', 'left')
      ->where('t.assigned_to', (int) $user_id)
      ->order_by('t.due_date', 'ASC')
      ->order_by('t.id', 'ASC')
      ->get()
      ->result_array();

    foreach ($rows as &$row) {
      $row['id']      = (int) $row['id'];
      $row['is_late'] = ((int) $row['is_late']) === 1;
    }
    unset($row);

    return $rows;
  }
}
