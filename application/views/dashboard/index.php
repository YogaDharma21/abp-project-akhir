<div class="row g-4 mb-4">
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row align-items-center">
          <div class="col-8">
            <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Total Proyek</p>
            <h5 class="font-weight-bolder mb-0"><?= $stats['total_projects']; ?></h5>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-primary shadow-primary text-center rounded-circle">
              <i class="ni ni-folder-17 text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row align-items-center">
          <div class="col-8">
            <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Tugas Aktif</p>
            <h5 class="font-weight-bolder mb-0"><?= $stats['active_tasks']; ?></h5>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-warning shadow-warning text-center rounded-circle">
              <i class="ni ni-bullet-list-67 text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row align-items-center">
          <div class="col-8">
            <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Tugas Selesai</p>
            <h5 class="font-weight-bolder mb-0"><?= $stats['completed_tasks']; ?></h5>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-success shadow-success text-center rounded-circle">
              <i class="ni ni-check-bold text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-sm-6">
    <div class="card shadow-sm h-100">
      <div class="card-body p-3">
        <div class="row align-items-center">
          <div class="col-8">
            <p class="text-sm mb-0 text-uppercase font-weight-bold text-secondary">Ketepatan Deadline</p>
            <h5 class="font-weight-bolder mb-0"><?= $stats['deadline_accuracy']; ?>%</h5>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape bg-gradient-info shadow-info text-center rounded-circle">
              <i class="ni ni-watch-time text-lg opacity-10" aria-hidden="true"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Daftar Proyek Aktif</h6>
          <p class="text-xs text-secondary mb-0">Proyek berjalan dan terjadwal di PT Nusantara Digital</p>
        </div>
        <a href="<?= base_url('projects'); ?>" class="btn btn-sm bg-gradient-primary mb-0">Semua Proyek</a>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Proyek &amp; Divisi</th>
                <th class="text-secondary text-xxs font-weight-bolder">Status</th>
                <th class="text-secondary text-xxs font-weight-bolder">Tenggat</th>
                <th class="text-secondary text-xxs font-weight-bolder">Progress</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($active_projects)): ?>
              <tr>
                <td colspan="5" class="text-center text-sm text-secondary py-4">Belum ada proyek aktif.</td>
              </tr>
              <?php else: ?>
                <?php foreach ($active_projects as $p):
                  $total = (int) $p['total_tasks'];
                  $done  = (int) $p['done_tasks'];
                  $pct   = $total > 0 ? round(($done / $total) * 100) : 0;
                  $badge = $p['status'] === 'proses' ? 'bg-gradient-info' : 'bg-gradient-secondary';
                  $label = $p['status'] === 'proses' ? 'Proses' : 'Belum Mulai';
                ?>
                <tr>
                  <td class="ps-4">
                    <h6 class="mb-0 text-sm"><?= html_escape($p['name']); ?></h6>
                    <p class="text-xs text-secondary mb-0"><?= html_escape($p['division_name'] ?? '-'); ?></p>
                  </td>
                  <td><span class="badge <?= $badge; ?>"><?= $label; ?></span></td>
                  <td class="text-xs font-weight-bold"><?= html_escape($p['end_date']); ?></td>
                  <td style="min-width: 170px;">
                    <div class="d-flex align-items-center">
                      <span class="me-2 text-xs font-weight-bold"><?= $pct; ?>% (<?= $done; ?>/<?= $total; ?>)</span>
                      <div class="progress w-100" style="height: 6px;">
                        <div class="progress-bar bg-gradient-info" role="progressbar" style="width: <?= $pct; ?>%;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                      </div>
                    </div>
                  </td>
                  <td class="text-center">
                    <a href="<?= base_url('projects/board/' . $p['id']); ?>" class="btn btn-xs bg-gradient-primary mb-0 me-1">Board</a>
                    <a href="<?= base_url('projects/map/' . $p['id']); ?>" class="btn btn-xs bg-gradient-info mb-0">Map</a>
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
