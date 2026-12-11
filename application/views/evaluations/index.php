<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager      = is_manager();
$status_opts  = ['Sangat Baik', 'Baik', 'Perlu Perhatian'];
$status_badge = [
  'Sangat Baik'     => 'bg-dark text-white',
  'Baik'            => 'bg-light text-dark border',
  'Perlu Perhatian' => 'bg-light text-dark border'
];
?>

<div class="row g-4 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Tugas Selesai</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= (int) $summary['done_tasks']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Tepat Deadline</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= (int) $summary['on_time_tasks']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Lewat Deadline</p>
          <h4 class="font-weight-bolder mb-0 text-dark"><?= (int) $summary['late_tasks']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3 d-flex align-items-center justify-content-between">
        <div>
          <p class="text-xs mb-1 text-uppercase font-weight-bold text-secondary">Perlu Perhatian</p>
          <h4 class="font-weight-bolder mb-0 text-dark" id="statAttentionCount"><?= (int) $summary['attention_count']; ?></h4>
        </div>
        <div class="stat-icon-mono">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6 class="mb-0">Ringkasan Evaluasi Anggota</h6>
        <p class="text-xs text-secondary mb-0">Pantau penyelesaian tugas, ketepatan deadline, dan status kerja anggota aktif</p>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Anggota</th>
                <th class="text-secondary text-xxs font-weight-bolder">Tugas Selesai</th>
                <th class="text-secondary text-xxs font-weight-bolder">Ketepatan Deadline</th>
                <th class="text-secondary text-xxs font-weight-bolder">Status Kerja</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($members)): ?>
              <tr>
                <td colspan="5" class="text-center text-sm text-secondary py-4">Belum ada data anggota aktif.</td>
              </tr>
              <?php else: ?>
                <?php foreach ($members as $m):
                  $total = (int) $m['total_tasks'];
                  $done  = (int) $m['done_tasks'];
                  $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
                  $badge = $status_badge[$m['work_status']] ?? 'bg-light text-dark border';
                ?>
                <tr>
                  <td class="ps-4">
                    <h6 class="mb-0 text-sm text-dark"><?= $esc($m['name']); ?></h6>
                    <p class="text-xs text-secondary mb-0">
                      <?= $esc($m['division_name'] ?: '-'); ?> &middot; <?= $esc($m['role_name'] ?: '-'); ?>
                    </p>
                  </td>
                  <td style="min-width: 190px;">
                    <div class="d-flex align-items-center gap-2">
                      <span class="text-xs font-weight-bold text-nowrap text-dark"><?= $done; ?>/<?= $total; ?> (<?= $pct; ?>%)</span>
                      <div class="progress w-100" style="height: 6px;">
                        <div class="progress-bar" role="progressbar" style="width: <?= $pct; ?>%;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-light text-dark border me-1"><?= (int) $m['on_time_tasks']; ?> Tepat</span>
                    <span class="badge bg-dark text-white"><?= (int) $m['late_tasks']; ?> Telat</span>
                  </td>
                  <td style="min-width: 170px;">
                    <?php if ($manager): ?>
                      <select class="form-select form-select-sm js-work-status"
                              data-user-id="<?= (int) $m['id']; ?>"
                              data-prev-value="<?= $esc($m['work_status']); ?>">
                        <?php foreach ($status_opts as $opt): ?>
                          <option value="<?= $esc($opt); ?>" <?= $m['work_status'] === $opt ? 'selected' : ''; ?>>
                            <?= $esc($opt); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                    <?php else: ?>
                      <span class="badge <?= $badge; ?>"><?= $esc($m['work_status']); ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <button type="button"
                            class="btn btn-xs btn-outline-dark mb-0 js-view-tasks"
                            data-user-id="<?= (int) $m['id']; ?>"
                            data-user-name="<?= $esc($m['name']); ?>">
                      Lihat Tugas
                    </button>
                  </td>
                </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="memberTasksModal" tabindex="-1" aria-labelledby="memberTasksModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title font-weight-bolder" id="memberTasksModalLabel">Daftar Tugas Anggota</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <div id="memberTasksStatus" class="text-center text-sm text-secondary py-4">Memuat tugas...</div>
        <div class="table-responsive d-none" id="memberTasksTableWrap">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Tugas</th>
                <th class="text-secondary text-xxs font-weight-bolder">Proyek</th>
                <th class="text-secondary text-xxs font-weight-bolder">Status</th>
                <th class="text-secondary text-xxs font-weight-bolder">Tenggat</th>
                <th class="text-secondary text-xxs font-weight-bolder">Ketepatan</th>
              </tr>
            </thead>
            <tbody id="memberTasksBody"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var updateStatusUrl = <?= json_encode(base_url('evaluations/update_status')); ?>;
  var memberTasksBase = <?= json_encode(base_url('evaluations/member_tasks/')); ?>;

  var statusLabels = {
    backlog:     { text: 'Backlog',     cls: 'bg-light text-dark border' },
    todo:        { text: 'To Do',       cls: 'bg-light text-dark border' },
    in_progress: { text: 'In Progress', cls: 'bg-light text-dark border' },
    done:        { text: 'Done',        cls: 'bg-dark text-white' }
  };

  function showToast(msg) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: msg,
        showConfirmButton: false,
        timer: 2000
      });
    }
  }

  function showError(msg) {
    if (typeof Swal !== 'undefined') {
      Swal.fire({ icon: 'error', title: 'Gagal', text: msg });
    } else {
      alert(msg);
    }
  }

  function refreshAttentionCount() {
    var counter = document.getElementById('statAttentionCount');
    if (!counter) return;
    var count = 0;
    document.querySelectorAll('.js-work-status').forEach(function (sel) {
      if (sel.value === 'Perlu Perhatian') count++;
    });
    counter.textContent = String(count);
  }

  document.querySelectorAll('.js-work-status').forEach(function (selectEl) {
    selectEl.addEventListener('change', function () {
      var userId    = selectEl.getAttribute('data-user-id');
      var prevValue = selectEl.getAttribute('data-prev-value') || selectEl.value;
      var nextValue = selectEl.value;
      var body      = new URLSearchParams({ user_id: userId, work_status: nextValue });

      selectEl.disabled = true;
      fetch(updateStatusUrl, {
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
            selectEl.value = prevValue;
            showError((result.data && result.data.message) ? result.data.message : 'Gagal memperbarui status kerja.');
            return;
          }
          selectEl.setAttribute('data-prev-value', nextValue);
          refreshAttentionCount();
          showToast(result.data.message || 'Status kerja diperbarui.');
        })
        .catch(function () {
          selectEl.value = prevValue;
          showError('Terjadi kesalahan jaringan saat memperbarui status kerja.');
        })
        .finally(function () {
          selectEl.disabled = false;
        });
    });
  });

  var modalEl = document.getElementById('memberTasksModal');
  if (modalEl && typeof bootstrap !== 'undefined') {
    var modal     = new bootstrap.Modal(modalEl);
    var modalTitle = document.getElementById('memberTasksModalLabel');
    var statusBox  = document.getElementById('memberTasksStatus');
    var tableWrap  = document.getElementById('memberTasksTableWrap');
    var tbody      = document.getElementById('memberTasksBody');

    function createBadge(text, cls) {
      var span = document.createElement('span');
      span.className = 'badge text-xxs ' + cls;
      span.textContent = text;
      return span;
    }

    function renderTasks(tasks) {
      tbody.innerHTML = '';
      if (!tasks || tasks.length === 0) {
        tableWrap.classList.add('d-none');
        statusBox.classList.remove('d-none');
        statusBox.textContent = 'Belum ada tugas yang ditugaskan.';
        return;
      }

      tasks.forEach(function (t) {
        var tr = document.createElement('tr');

        var tdTitle = document.createElement('td');
        tdTitle.className = 'ps-4 text-sm font-weight-bold';
        tdTitle.textContent = t.title || '-';

        var tdProject = document.createElement('td');
        tdProject.className = 'text-xs text-secondary';
        tdProject.textContent = t.project_name || '-';

        var tdStatus = document.createElement('td');
        var stInfo = statusLabels[t.status] || { text: t.status || '-', cls: 'bg-light text-dark border' };
        tdStatus.appendChild(createBadge(stInfo.text, stInfo.cls));

        var tdDue = document.createElement('td');
        tdDue.className = 'text-xs text-secondary';
        tdDue.textContent = t.due_date || '-';

        var tdTiming = document.createElement('td');
        if (t.is_late) {
          tdTiming.appendChild(createBadge('Telat', 'bg-dark text-white'));
        } else if (!t.due_date) {
          tdTiming.appendChild(createBadge('Tanpa Tenggat', 'bg-light text-dark border'));
        } else {
          tdTiming.appendChild(createBadge('Tepat Waktu', 'bg-light text-dark border'));
        }

        tr.appendChild(tdTitle);
        tr.appendChild(tdProject);
        tr.appendChild(tdStatus);
        tr.appendChild(tdDue);
        tr.appendChild(tdTiming);
        tbody.appendChild(tr);
      });

      statusBox.classList.add('d-none');
      tableWrap.classList.remove('d-none');
    }

    document.querySelectorAll('.js-view-tasks').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var userId   = btn.getAttribute('data-user-id');
        var userName = btn.getAttribute('data-user-name') || 'Anggota';

        modalTitle.textContent = 'Daftar Tugas - ' + userName;
        tbody.innerHTML = '';
        tableWrap.classList.add('d-none');
        statusBox.classList.remove('d-none');
        statusBox.textContent = 'Memuat tugas...';
        modal.show();

        fetch(memberTasksBase + encodeURIComponent(userId), { method: 'GET' })
          .then(function (res) {
            return res.json().then(function (data) {
              return { ok: res.ok, data: data };
            });
          })
          .then(function (result) {
            if (!result.ok || !result.data || !result.data.ok) {
              statusBox.textContent = (result.data && result.data.message) ? result.data.message : 'Gagal memuat tugas.';
              return;
            }
            renderTasks(result.data.tasks || []);
          })
          .catch(function () {
            statusBox.textContent = 'Terjadi kesalahan jaringan saat memuat tugas.';
          });
      });
    });
  }
});
</script>
