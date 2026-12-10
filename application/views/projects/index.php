<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager = is_manager();
$status_map = [
  'belum_mulai' => ['label' => 'Belum Mulai', 'badge' => 'bg-gradient-secondary'],
  'proses'      => ['label' => 'Proses',      'badge' => 'bg-gradient-info'],
  'selesai'     => ['label' => 'Selesai',     'badge' => 'bg-gradient-success']
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('projects'); ?>" class="btn btn-sm mb-0 <?= $division_id === NULL ? 'bg-gradient-primary' : 'btn-white text-dark'; ?>">
      Semua Divisi
    </a>
    <?php foreach ($divisions as $d): ?>
      <a href="<?= base_url('projects?division_id=' . (int) $d['id']); ?>" class="btn btn-sm mb-0 <?= ((int) $division_id === (int) $d['id']) ? 'bg-gradient-primary' : 'btn-white text-dark'; ?>">
        <?= $esc($d['name']); ?>
      </a>
    <?php endforeach; ?>
  </div>

  <?php if ($manager): ?>
  <button type="button" class="btn btn-sm bg-gradient-dark mb-0" data-bs-toggle="collapse" data-bs-target="#projectFormCollapse" aria-expanded="<?= $edit_project ? 'true' : 'false'; ?>">
    <?= $edit_project ? 'Form Edit Proyek' : '+ Tambah Proyek'; ?>
  </button>
  <?php endif; ?>
</div>

<?php if ($manager): ?>
<div class="collapse <?= $edit_project ? 'show' : ''; ?> mb-4" id="projectFormCollapse">
  <div class="card shadow-sm">
    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
      <div>
        <h6 class="mb-0"><?= $edit_project ? 'Edit Proyek' : 'Tambah Proyek Baru'; ?></h6>
        <p class="text-xs text-secondary mb-0">Lengkapi target tanggal, divisi pelaksana, dan status proyek</p>
      </div>
      <?php if ($edit_project): ?>
        <a href="<?= base_url('projects'); ?>" class="btn btn-xs btn-outline-secondary mb-0">Batal Edit</a>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <form method="post" action="<?= base_url($edit_project ? 'projects/update/' . (int) $edit_project['id'] : 'projects/store'); ?>">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-control-label">Nama Proyek</label>
            <input type="text" name="name" class="form-control" maxlength="150" value="<?= $esc($edit_project['name'] ?? ''); ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-control-label">Divisi</label>
            <select name="division_id" class="form-select" required>
              <option value="">-- Pilih Divisi --</option>
              <?php foreach ($divisions as $d): ?>
              <option value="<?= (int) $d['id']; ?>" <?= ((int) ($edit_project['division_id'] ?? 0) === (int) $d['id']) ? 'selected' : ''; ?>>
                <?= $esc($d['name']); ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-control-label">Status</label>
            <select name="status" class="form-select" required>
              <?php $cur_status = $edit_project['status'] ?? 'belum_mulai'; ?>
              <option value="belum_mulai" <?= $cur_status === 'belum_mulai' ? 'selected' : ''; ?>>Belum Mulai</option>
              <option value="proses" <?= $cur_status === 'proses' ? 'selected' : ''; ?>>Proses</option>
              <option value="selesai" <?= $cur_status === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-control-label">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control" value="<?= $esc($edit_project['start_date'] ?? ''); ?>" required>
          </div>
          <div class="col-md-3">
            <label class="form-control-label">Tanggal Selesai</label>
            <input type="date" name="end_date" class="form-control" value="<?= $esc($edit_project['end_date'] ?? ''); ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-control-label">Deskripsi</label>
            <input type="text" name="description" class="form-control" value="<?= $esc($edit_project['description'] ?? ''); ?>" placeholder="Ringkasan ruang lingkup proyek">
          </div>
        </div>
        <div class="mt-3 d-flex gap-2">
          <button type="submit" class="btn btn-sm bg-gradient-primary mb-0">
            <?= $edit_project ? 'Perbarui Proyek' : 'Simpan Proyek'; ?>
          </button>
          <?php if ($edit_project): ?>
            <a href="<?= base_url('projects'); ?>" class="btn btn-sm btn-outline-secondary mb-0">Batal</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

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
      $status_info = $status_map[$p['status']] ?? ['label' => $p['status'], 'badge' => 'bg-gradient-secondary'];
    ?>
    <div class="col-xl-4 col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="text-xxs font-weight-bolder text-primary text-uppercase">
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
              <span class="text-xs font-weight-bold"><?= $pct; ?>% (<?= $done; ?>/<?= $total; ?>)</span>
            </div>
            <div class="progress" style="height: 6px;">
              <div class="progress-bar bg-gradient-info" role="progressbar" style="width: <?= $pct; ?>%;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>

          <div class="d-flex flex-wrap gap-2 mb-3">
            <span class="badge bg-gradient-secondary">Belum: <?= $not_done; ?></span>
            <span class="badge bg-gradient-info">Proses: <?= $in_progress; ?></span>
            <span class="badge bg-gradient-success">Selesai: <?= $done; ?></span>
          </div>

          <div class="mt-auto pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex gap-2">
              <a href="<?= base_url('projects/board/' . (int) $p['id']); ?>" class="btn btn-xs bg-gradient-primary mb-0">Board</a>
              <a href="<?= base_url('projects/map/' . (int) $p['id']); ?>" class="btn btn-xs bg-gradient-info mb-0">Map</a>
            </div>
            <?php if ($manager): ?>
            <div class="d-flex gap-2">
              <a href="<?= base_url('projects/index/' . (int) $p['id']); ?>" class="btn btn-xs bg-gradient-warning mb-0">Edit</a>
              <a href="<?= base_url('projects/delete/' . (int) $p['id']); ?>" data-confirm="Hapus proyek <?= $esc($p['name']); ?> beserta seluruh tugasnya?" class="btn btn-xs bg-gradient-danger mb-0 btn-delete">Hapus</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
