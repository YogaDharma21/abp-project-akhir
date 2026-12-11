<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager = is_manager();
$status_map = [
  'belum_mulai' => ['label' => 'Belum Mulai', 'badge' => 'bg-light text-dark border'],
  'proses'      => ['label' => 'Proses',      'badge' => 'bg-light text-dark border'],
  'selesai'     => ['label' => 'Selesai',     'badge' => 'bg-dark text-white']
];
?>

<div class="card shadow-sm mb-4">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="d-flex flex-wrap gap-2">
      <a href="<?= base_url('projects'); ?>" class="btn btn-sm mb-0 <?= $division_id === NULL ? 'btn-dark' : 'btn-outline-secondary'; ?>">
        Semua Divisi
      </a>
      <?php foreach ($divisions as $d): ?>
        <a href="<?= base_url('projects?division_id=' . (int) $d['id']); ?>" class="btn btn-sm mb-0 <?= ((int) $division_id === (int) $d['id']) ? 'btn-dark' : 'btn-outline-secondary'; ?>">
          <?= $esc($d['name']); ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if ($manager): ?>
    <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddProject">
      + Tambah Proyek
    </button>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4">
  <?php if (empty($projects)): ?>
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-body text-center py-5">
        <h6 class="mb-1">Belum ada proyek</h6>
        <p class="text-xs text-secondary mb-0">Tidak ada proyek pada filter divisi ini.</p>
      </div>
    </div>
  </div>
  <?php else: ?>
    <?php foreach ($projects as $p):
      $total       = (int) $p['total_tasks'];
      $not_done    = (int) $p['not_done_count'];
      $in_progress = (int) $p['in_progress_count'];
      $done        = (int) $p['done_count'];
      $pct         = $total > 0 ? round(($done / $total) * 100) : 0;
      $status_info = $status_map[$p['status']] ?? ['label' => $p['status'], 'badge' => 'bg-light text-dark border'];
    ?>
    <div class="col-xl-4 col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-xxs font-weight-bolder text-secondary text-uppercase">
              <?= $esc($p['division_name'] ?? 'Tanpa Divisi'); ?>
            </span>
            <span class="badge <?= $status_info['badge']; ?>"><?= $esc($status_info['label']); ?></span>
          </div>

          <h6 class="font-weight-bolder mb-1">
            <a href="<?= base_url('projects/board/' . (int) $p['id']); ?>" class="text-dark text-decoration-none">
              <?= $esc($p['name']); ?>
            </a>
          </h6>
          <p class="text-xs text-secondary mb-3">
            <?= $esc($p['description'] ?: 'Belum ada deskripsi proyek.'); ?>
          </p>

          <div class="text-xs text-dark mb-3">
            <span class="text-secondary">Deadline:</span>
            <span class="font-weight-bold"><?= $esc($p['end_date'] ?: '-'); ?></span>
            <?php if (!empty($p['start_date'])): ?>
              <span class="text-secondary">(Mulai <?= $esc($p['start_date']); ?>)</span>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="text-xs text-secondary">Progress</span>
              <span class="text-xs font-weight-bold text-dark"><?= $pct; ?>% (<?= $done; ?>/<?= $total; ?>)</span>
            </div>
            <div class="progress" style="height: 6px;">
              <div class="progress-bar" role="progressbar" style="width: <?= $pct; ?>%;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge bg-light text-dark border">Belum: <?= $not_done; ?></span>
            <span class="badge bg-light text-dark border">Proses: <?= $in_progress; ?></span>
            <span class="badge bg-dark text-white">Selesai: <?= $done; ?></span>
          </div>

          <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <a href="<?= base_url('projects/board/' . (int) $p['id']); ?>" class="btn btn-xs btn-dark mb-0">Kanban Board</a>
            <?php if ($manager): ?>
            <div class="d-flex gap-2">
              <button type="button"
                      class="btn btn-xs btn-outline-dark mb-0 btn-edit-project"
                      data-id="<?= (int) $p['id']; ?>"
                      data-name="<?= $esc($p['name']); ?>"
                      data-division-id="<?= (int) $p['division_id']; ?>"
                      data-status="<?= $esc($p['status']); ?>"
                      data-start-date="<?= $esc($p['start_date'] ?? ''); ?>"
                      data-end-date="<?= $esc($p['end_date'] ?? ''); ?>"
                      data-description="<?= $esc($p['description'] ?? ''); ?>">
                Edit
              </button>
              <a href="<?= base_url('projects/delete/' . (int) $p['id']); ?>" data-confirm="Hapus proyek <?= $esc($p['name']); ?> beserta seluruh tugasnya?" class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<?php if ($manager): ?>
<div class="modal fade" id="projectModal" tabindex="-1" aria-labelledby="projectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" id="projectForm" action="<?= base_url('projects/store'); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="projectModalLabel">Tambah Proyek Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-control-label">Nama Proyek</label>
              <input type="text" name="name" id="projectName" class="form-control" maxlength="150" required>
            </div>
            <div class="col-md-3">
              <label class="form-control-label">Divisi</label>
              <select name="division_id" id="projectDivision" class="form-select" required>
                <option value="">-- Pilih Divisi --</option>
                <?php foreach ($divisions as $d): ?>
                <option value="<?= (int) $d['id']; ?>"><?= $esc($d['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-control-label">Status</label>
              <select name="status" id="projectStatus" class="form-select" required>
                <option value="belum_mulai">Belum Mulai</option>
                <option value="proses">Proses</option>
                <option value="selesai">Selesai</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Tanggal Mulai</label>
              <input type="date" name="start_date" id="projectStartDate" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Tanggal Selesai</label>
              <input type="date" name="end_date" id="projectEndDate" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-control-label">Deskripsi</label>
              <textarea name="description" id="projectDescription" class="form-control" rows="3" placeholder="Ringkasan ruang lingkup proyek"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="projectSubmitBtn">Simpan Proyek</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('projectModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  var modal      = new bootstrap.Modal(modalEl);
  var form       = document.getElementById('projectForm');
  var modalLabel = document.getElementById('projectModalLabel');
  var submitBtn  = document.getElementById('projectSubmitBtn');
  var nameInput  = document.getElementById('projectName');
  var divSelect  = document.getElementById('projectDivision');
  var statSelect = document.getElementById('projectStatus');
  var startInput = document.getElementById('projectStartDate');
  var endInput   = document.getElementById('projectEndDate');
  var descInput  = document.getElementById('projectDescription');
  var storeUrl   = <?= json_encode(base_url('projects/store')); ?>;
  var updateBase = <?= json_encode(base_url('projects/update/')); ?>;

  var addBtn = document.getElementById('btnAddProject');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      form.setAttribute('action', storeUrl);
      modalLabel.textContent = 'Tambah Proyek Baru';
      submitBtn.textContent  = 'Simpan Proyek';
      nameInput.value        = '';
      divSelect.value        = '';
      statSelect.value       = 'belum_mulai';
      startInput.value       = '';
      endInput.value         = '';
      descInput.value        = '';
      modal.show();
    });
  }

  document.querySelectorAll('.btn-edit-project').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      form.setAttribute('action', updateBase + id);
      modalLabel.textContent = 'Edit Proyek';
      submitBtn.textContent  = 'Perbarui Proyek';
      nameInput.value        = btn.getAttribute('data-name') || '';
      divSelect.value        = btn.getAttribute('data-division-id') || '';
      statSelect.value       = btn.getAttribute('data-status') || 'belum_mulai';
      startInput.value       = btn.getAttribute('data-start-date') || '';
      endInput.value         = btn.getAttribute('data-end-date') || '';
      descInput.value        = btn.getAttribute('data-description') || '';
      modal.show();
    });
  });

  <?php if (!empty($edit_project)): ?>
  form.setAttribute('action', updateBase + <?= (int) $edit_project['id']; ?>);
  modalLabel.textContent = 'Edit Proyek';
  submitBtn.textContent  = 'Perbarui Proyek';
  nameInput.value        = <?= json_encode((string) $edit_project['name']); ?>;
  divSelect.value        = <?= json_encode((string) $edit_project['division_id']); ?>;
  statSelect.value       = <?= json_encode((string) $edit_project['status']); ?>;
  startInput.value       = <?= json_encode((string) ($edit_project['start_date'] ?? '')); ?>;
  endInput.value         = <?= json_encode((string) ($edit_project['end_date'] ?? '')); ?>;
  descInput.value        = <?= json_encode((string) ($edit_project['description'] ?? '')); ?>;
  modal.show();
  <?php endif; ?>
});
</script>
<?php endif; ?>
