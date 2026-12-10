<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager         = is_manager();
$current_user_id = (int) $this->session->userdata('user_id');

$columns = [
  'backlog'     => ['label' => 'Backlog',     'badge' => 'bg-light text-dark border'],
  'todo'        => ['label' => 'To Do',       'badge' => 'bg-light text-dark border'],
  'in_progress' => ['label' => 'In Progress', 'badge' => 'bg-light text-dark border'],
  'done'        => ['label' => 'Done',        'badge' => 'bg-dark text-white']
];
$col_keys = array_keys($columns);

$total_tasks = count($all_tasks);
$done_tasks  = count($tasks['done'] ?? []);
$pct         = $total_tasks > 0 ? round(($done_tasks / $total_tasks) * 100) : 0;
$now_ts      = time();
?>

<style>
  .kanban-card[data-can-move="1"] {
    cursor: grab;
    transition: transform 0.12s ease, box-shadow 0.12s ease;
  }
  .kanban-card[data-can-move="1"]:active {
    cursor: grabbing;
  }
  .kanban-card.is-dragging {
    opacity: 0.5;
  }
  .kanban-dropzone.is-dragover {
    background: rgba(17, 17, 17, 0.06);
    border-radius: 0.75rem;
    outline: 2px dashed #111111;
  }
</style>

<div class="card shadow-sm mb-4">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <div class="d-flex align-items-center gap-2 mb-1">
        <h5 class="font-weight-bolder mb-0"><?= $esc($project['name']); ?></h5>
        <span class="badge bg-dark text-white"><?= $done_tasks; ?>/<?= $total_tasks; ?> Selesai (<?= $pct; ?>%)</span>
      </div>
      <p class="text-xs text-secondary mb-0">
        <?= $esc($project['description'] ?: 'Kelola tugas proyek melalui kolom status di bawah ini.'); ?>
        <?php if (!empty($project['start_date']) || !empty($project['end_date'])): ?>
          &middot; Jadwal: <?= $esc($project['start_date'] ?: '-'); ?> s/d <?= $esc($project['end_date'] ?: '-'); ?>
        <?php endif; ?>
      </p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <?php if (!empty($all_projects)): ?>
      <select class="form-select form-select-sm w-auto" aria-label="Pilih Proyek" onchange="if (this.value) window.location.href = this.value;">
        <?php foreach ($all_projects as $ap): ?>
        <option value="<?= base_url('projects/board/' . (int) $ap['id']); ?>" <?= ((int) $ap['id'] === (int) $project['id']) ? 'selected' : ''; ?>>
          <?= $esc($ap['name']); ?>
        </option>
        <?php endforeach; ?>
      </select>
      <?php endif; ?>
      <a href="<?= base_url('projects'); ?>" class="btn btn-sm btn-outline-secondary mb-0">Daftar Proyek</a>
      <a href="<?= base_url('projects/map/' . (int) $project['id']); ?>" class="btn btn-sm btn-outline-dark mb-0">Map Timeline</a>
      <?php if ($manager): ?>
      <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddTask">
        + Tambah Tugas
      </button>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="row g-4">
  <?php foreach ($col_keys as $col_idx => $col_key):
    $col       = $columns[$col_key];
    $col_items = $tasks[$col_key] ?? [];
  ?>
  <div class="col-xl-3 col-md-6">
    <div class="card shadow-sm h-100 kanban-column" data-status="<?= $esc($col_key); ?>">
      <div class="card-header bg-transparent pb-2 d-flex justify-content-between align-items-center">
        <h6 class="font-weight-bolder mb-0 text-sm"><?= $esc($col['label']); ?></h6>
        <span class="badge <?= $col['badge']; ?> kanban-col-count" data-status="<?= $esc($col_key); ?>">
          <?= count($col_items); ?>
        </span>
      </div>

      <div class="card-body pt-2 kanban-dropzone d-flex flex-column gap-3" data-status="<?= $esc($col_key); ?>" style="min-height: 360px;">
        <div class="text-center text-xs text-secondary py-4 border border-dashed rounded kanban-empty <?= empty($col_items) ? '' : 'd-none'; ?>">
          Belum ada tugas
        </div>

        <?php foreach ($col_items as $t):
          $can_move    = $manager || ((int) $t['assigned_to'] === $current_user_id);
          $due_ts      = !empty($t['due_date']) ? strtotime($t['due_date']) : FALSE;
          $is_overdue  = ($due_ts !== FALSE && $due_ts < $now_ts && $t['status'] !== 'done');
          $due_label   = $due_ts !== FALSE ? date('d M H:i', $due_ts) : 'Tanpa tenggat';
          $start_input = !empty($t['start_at']) ? date('Y-m-d\TH:i', strtotime($t['start_at'])) : '';
          $due_input   = !empty($t['due_date']) ? date('Y-m-d\TH:i', strtotime($t['due_date'])) : '';
        ?>
        <div class="card shadow-sm mb-0 kanban-card"
             draggable="<?= $can_move ? 'true' : 'false'; ?>"
             data-task-id="<?= (int) $t['id']; ?>"
             data-status="<?= $esc($t['status']); ?>"
             data-can-move="<?= $can_move ? '1' : '0'; ?>"
             data-due-ts="<?= $due_ts !== FALSE ? (int) $due_ts : 0; ?>"
             data-due-label="<?= $esc($due_label); ?>">
          <div class="card-body p-3">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
              <h6 class="text-sm font-weight-bolder mb-0 text-dark"><?= $esc($t['title']); ?></h6>
              <span class="badge bg-light text-dark border text-xxs flex-shrink-0">
                <?= $esc($t['assignee_name'] ?: 'Belum Ditunjuk'); ?>
              </span>
            </div>

            <?php if (!empty($t['description'])): ?>
            <p class="text-xs text-secondary mb-2"><?= $esc($t['description']); ?></p>
            <?php endif; ?>

            <?php if (!empty($t['depends_on_title'])): ?>
            <div class="text-xxs text-dark font-weight-bold mb-2">
              Dependensi: <?= $esc($t['depends_on_title']); ?>
            </div>
            <?php endif; ?>

            <div class="mb-2">
              <?php if ($t['status'] === 'done'): ?>
                <span class="badge bg-dark text-white text-xxs task-due-badge">Selesai</span>
              <?php elseif ($is_overdue): ?>
                <span class="badge bg-dark text-white text-xxs task-due-badge">Lewat Deadline (<?= $esc($due_label); ?>)</span>
              <?php else: ?>
                <span class="badge bg-light text-dark border text-xxs task-due-badge"><?= $esc($due_label); ?></span>
              <?php endif; ?>
            </div>

            <div class="pt-2 border-top d-flex justify-content-between align-items-center gap-2">
              <div class="d-flex gap-1">
                <?php if ($manager): ?>
                <button type="button"
                        class="btn btn-xs btn-outline-dark mb-0 btn-edit-task"
                        data-id="<?= (int) $t['id']; ?>"
                        data-title="<?= $esc($t['title']); ?>"
                        data-description="<?= $esc($t['description'] ?? ''); ?>"
                        data-assigned-to="<?= (int) ($t['assigned_to'] ?? 0); ?>"
                        data-depends-on="<?= (int) ($t['depends_on_task_id'] ?? 0); ?>"
                        data-status="<?= $esc($t['status']); ?>"
                        data-start-at="<?= $esc($start_input); ?>"
                        data-due-date="<?= $esc($due_input); ?>">
                  Edit
                </button>
                <a href="<?= base_url('projects/delete_task/' . (int) $t['id']); ?>"
                   data-confirm="Hapus tugas <?= $esc($t['title']); ?>?"
                   class="btn btn-xs btn-outline-secondary mb-0 btn-delete">
                  Hapus
                </a>
                <?php endif; ?>
              </div>

              <div class="d-flex gap-1 ms-auto">
                <button type="button"
                        class="btn btn-xs btn-outline-secondary mb-0 btn-move-prev"
                        title="Geser ke kiri"
                        <?= ($can_move && $col_idx > 0) ? '' : 'disabled'; ?>>
                  &larr;
                </button>
                <button type="button"
                        class="btn btn-xs btn-outline-dark mb-0 btn-move-next"
                        title="Geser ke kanan"
                        <?= ($can_move && $col_idx < 3) ? '' : 'disabled'; ?>>
                  &rarr;
                </button>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php if ($manager): ?>
<div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" id="taskForm" action="<?= base_url('projects/store_task/' . (int) $project['id']); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="taskModalLabel">Tambah Tugas Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-control-label">Judul Tugas</label>
              <input type="text" name="title" id="taskTitle" class="form-control" maxlength="150" required>
            </div>
            <div class="col-md-4">
              <label class="form-control-label">Status</label>
              <select name="status" id="taskStatus" class="form-select" required>
                <option value="backlog">Backlog</option>
                <option value="todo">To Do</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Pelaksana</label>
              <select name="assigned_to" id="taskAssignee" class="form-select">
                <option value="">-- Belum Ditunjuk --</option>
                <?php foreach ($users as $u): ?>
                <option value="<?= (int) $u['id']; ?>">
                  <?= $esc($u['name']); ?><?= !empty($u['division_name']) ? ' (' . $esc($u['division_name']) . ')' : ''; ?>
                </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Dependensi Tugas</label>
              <select name="depends_on_task_id" id="taskDependsOn" class="form-select">
                <option value="">-- Tidak Ada Dependensi --</option>
                <?php foreach ($all_tasks as $opt): ?>
                <option value="<?= (int) $opt['id']; ?>"><?= $esc($opt['title']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Waktu Mulai</label>
              <input type="datetime-local" name="start_at" id="taskStartAt" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Tenggat Waktu</label>
              <input type="datetime-local" name="due_date" id="taskDueDate" class="form-control">
            </div>
            <div class="col-12">
              <label class="form-control-label">Deskripsi</label>
              <textarea name="description" id="taskDescription" class="form-control" rows="3" placeholder="Detail pekerjaan dan target hasil"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="taskSubmitBtn">Simpan Tugas</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var statusOrder = ['backlog', 'todo', 'in_progress', 'done'];
  var moveUrl     = <?= json_encode(base_url('projects/move_task')); ?>;
  var storeUrl    = <?= json_encode(base_url('projects/store_task/' . (int) $project['id'])); ?>;
  var updateBase  = <?= json_encode(base_url('projects/update_task/')); ?>;
  var draggedCard = null;

  function showMoveError(msg) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
    } else {
      alert(msg);
    }
  }

  function refreshColumnMeta() {
    statusOrder.forEach(function (st) {
      var zone  = document.querySelector('.kanban-dropzone[data-status="' + st + '"]');
      var badge = document.querySelector('.kanban-col-count[data-status="' + st + '"]');
      if (!zone || !badge) return;
      var cards = zone.querySelectorAll('.kanban-card');
      badge.textContent = String(cards.length);
      var emptyBox = zone.querySelector('.kanban-empty');
      if (emptyBox) {
        emptyBox.classList.toggle('d-none', cards.length > 0);
      }
    });
  }

  function updateCardState(card, newStatus) {
    card.setAttribute('data-status', newStatus);
    var idx     = statusOrder.indexOf(newStatus);
    var canMove = card.getAttribute('data-can-move') === '1';
    var prevBtn = card.querySelector('.btn-move-prev');
    var nextBtn = card.querySelector('.btn-move-next');
    if (prevBtn) prevBtn.disabled = !(canMove && idx > 0);
    if (nextBtn) nextBtn.disabled = !(canMove && idx < statusOrder.length - 1);

    var dueBadge = card.querySelector('.task-due-badge');
    if (dueBadge) {
      var dueTs    = parseInt(card.getAttribute('data-due-ts') || '0', 10);
      var dueLabel = card.getAttribute('data-due-label') || 'Tanpa tenggat';
      var nowSec   = Math.floor(Date.now() / 1000);
      dueBadge.className = 'badge text-xxs task-due-badge';
      if (newStatus === 'done') {
        dueBadge.classList.add('bg-dark', 'text-white');
        dueBadge.textContent = 'Selesai';
      } else if (dueTs > 0 && dueTs < nowSec) {
        dueBadge.classList.add('bg-dark', 'text-white');
        dueBadge.textContent = 'Lewat Deadline (' + dueLabel + ')';
      } else {
        dueBadge.classList.add('bg-light', 'text-dark', 'border');
        dueBadge.textContent = dueLabel;
      }
    }

    var editBtn = card.querySelector('.btn-edit-task');
    if (editBtn) {
      editBtn.setAttribute('data-status', newStatus);
    }
  }

  function moveTask(card, targetStatus) {
    if (!card || card.getAttribute('data-can-move') !== '1') return;
    var currentStatus = card.getAttribute('data-status');
    if (!targetStatus || targetStatus === currentStatus) return;

    var taskId = card.getAttribute('data-task-id');
    var body   = new URLSearchParams({ task_id: taskId, status: targetStatus });

    fetch(moveUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
      body: body.toString()
    })
      .then(function (res) {
        return res.json().then(function (data) {
          return { ok: res.ok, data: data };
        });
      })
      .then(function (result) {
        if (!result.ok || !result.data || !result.data.ok) {
          showMoveError((result.data && result.data.message) ? result.data.message : 'Gagal memindahkan tugas.');
          return;
        }
        var targetZone = document.querySelector('.kanban-dropzone[data-status="' + targetStatus + '"]');
        if (targetZone) {
          targetZone.appendChild(card);
          updateCardState(card, targetStatus);
          refreshColumnMeta();
        }
      })
      .catch(function () {
        showMoveError('Terjadi kesalahan jaringan saat memindahkan tugas.');
      });
  }

  document.querySelectorAll('.kanban-card').forEach(function (card) {
    var prevBtn = card.querySelector('.btn-move-prev');
    var nextBtn = card.querySelector('.btn-move-next');

    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        var idx = statusOrder.indexOf(card.getAttribute('data-status'));
        if (idx > 0) moveTask(card, statusOrder[idx - 1]);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        var idx = statusOrder.indexOf(card.getAttribute('data-status'));
        if (idx >= 0 && idx < statusOrder.length - 1) moveTask(card, statusOrder[idx + 1]);
      });
    }

    card.addEventListener('dragstart', function (e) {
      if (card.getAttribute('data-can-move') !== '1') {
        e.preventDefault();
        return;
      }
      draggedCard = card;
      card.classList.add('is-dragging');
      if (e.dataTransfer) {
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', card.getAttribute('data-task-id'));
      }
    });

    card.addEventListener('dragend', function () {
      card.classList.remove('is-dragging');
      draggedCard = null;
      document.querySelectorAll('.kanban-dropzone').forEach(function (z) {
        z.classList.remove('is-dragover');
      });
    });
  });

  document.querySelectorAll('.kanban-dropzone').forEach(function (zone) {
    zone.addEventListener('dragover', function (e) {
      if (!draggedCard) return;
      e.preventDefault();
      zone.classList.add('is-dragover');
    });

    zone.addEventListener('dragleave', function () {
      zone.classList.remove('is-dragover');
    });

    zone.addEventListener('drop', function (e) {
      e.preventDefault();
      zone.classList.remove('is-dragover');
      if (draggedCard) {
        moveTask(draggedCard, zone.getAttribute('data-status'));
      }
    });
  });

  var modalEl = document.getElementById('taskModal');
  if (modalEl && typeof bootstrap !== 'undefined') {
    var taskModal    = new bootstrap.Modal(modalEl);
    var taskForm     = document.getElementById('taskForm');
    var modalLabel   = document.getElementById('taskModalLabel');
    var submitBtn    = document.getElementById('taskSubmitBtn');
    var titleInput   = document.getElementById('taskTitle');
    var statusSelect = document.getElementById('taskStatus');
    var assignSelect = document.getElementById('taskAssignee');
    var depSelect    = document.getElementById('taskDependsOn');
    var startInput   = document.getElementById('taskStartAt');
    var dueInput     = document.getElementById('taskDueDate');
    var descInput    = document.getElementById('taskDescription');

    function resetDepOptions(excludeId) {
      Array.prototype.forEach.call(depSelect.options, function (opt) {
        var hide = excludeId && opt.value === String(excludeId);
        opt.hidden   = hide;
        opt.disabled = hide;
      });
    }

    var addBtn = document.getElementById('btnAddTask');
    if (addBtn) {
      addBtn.addEventListener('click', function () {
        taskForm.setAttribute('action', storeUrl);
        modalLabel.textContent = 'Tambah Tugas Baru';
        submitBtn.textContent  = 'Simpan Tugas';
        titleInput.value       = '';
        statusSelect.value     = 'backlog';
        assignSelect.value     = '';
        depSelect.value        = '';
        startInput.value       = '';
        dueInput.value         = '';
        descInput.value        = '';
        resetDepOptions(null);
        taskModal.show();
      });
    }

    document.querySelectorAll('.btn-edit-task').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var id = btn.getAttribute('data-id');
        taskForm.setAttribute('action', updateBase + id);
        modalLabel.textContent = 'Edit Tugas';
        submitBtn.textContent  = 'Perbarui Tugas';
        titleInput.value       = btn.getAttribute('data-title') || '';
        statusSelect.value     = btn.getAttribute('data-status') || 'backlog';
        assignSelect.value     = (btn.getAttribute('data-assigned-to') && btn.getAttribute('data-assigned-to') !== '0')
          ? btn.getAttribute('data-assigned-to')
          : '';
        depSelect.value        = (btn.getAttribute('data-depends-on') && btn.getAttribute('data-depends-on') !== '0')
          ? btn.getAttribute('data-depends-on')
          : '';
        startInput.value       = btn.getAttribute('data-start-at') || '';
        dueInput.value         = btn.getAttribute('data-due-date') || '';
        descInput.value        = btn.getAttribute('data-description') || '';
        resetDepOptions(id);
        taskModal.show();
      });
    });
  }
});
</script>
