<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager = is_manager();
?>

<div class="row g-4 mb-4">
  <?php if ($manager): ?>
  <div class="col-lg-4">
    <div class="card shadow-sm h-100">
      <div class="card-header pb-0">
        <h6 class="mb-0"><?= $edit_division ? 'Ubah Divisi' : 'Tambah Divisi Baru'; ?></h6>
        <p class="text-xs text-secondary mb-0">Kelola struktur divisi kerja tim</p>
      </div>
      <div class="card-body">
        <form method="post" action="<?= base_url($edit_division ? 'teams/update/' . (int) $edit_division['id'] : 'teams/store'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Nama Divisi</label>
            <input type="text" name="name" class="form-control" maxlength="100" value="<?= $esc($edit_division['name'] ?? ''); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Deskripsi</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Fokus dan tanggung jawab divisi"><?= $esc($edit_division['description'] ?? ''); ?></textarea>
          </div>
          <button type="submit" class="btn bg-gradient-primary btn-sm w-100 mb-0">
            <?= $edit_division ? 'Perbarui Divisi' : 'Simpan Divisi'; ?>
          </button>
          <?php if ($edit_division): ?>
            <a href="<?= base_url('teams'); ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2 mb-0">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="<?= $manager ? 'col-lg-8' : 'col-12'; ?>">
    <div class="row g-4">
      <?php if (empty($divisions)): ?>
      <div class="col-12">
        <div class="card shadow-sm">
          <div class="card-body text-center py-5">
            <p class="text-sm text-secondary mb-0">Belum ada divisi terdaftar.</p>
          </div>
        </div>
      </div>
      <?php else: ?>
        <?php foreach ($divisions as $d): ?>
        <div class="<?= $manager ? 'col-md-6' : 'col-xl-4 col-md-6'; ?>">
          <div class="card shadow-sm h-100">
            <div class="card-body d-flex flex-column">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h6 class="font-weight-bolder mb-0"><?= $esc($d['name']); ?></h6>
                <span class="badge bg-gradient-primary"><?= (int) $d['member_count']; ?> Anggota</span>
              </div>
              <p class="text-xs text-secondary mb-3">
                <?= $esc($d['description'] ?: 'Belum ada deskripsi divisi.'); ?>
              </p>
              <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                <span class="text-xs font-weight-bold text-dark">
                  <?= (int) $d['project_count']; ?> Proyek
                </span>
                <?php if ($manager): ?>
                <div class="d-flex gap-2">
                  <a href="<?= base_url('teams/index/' . (int) $d['id']); ?>" class="btn btn-xs bg-gradient-warning mb-0">Edit</a>
                  <a href="<?= base_url('teams/delete/' . (int) $d['id']); ?>" data-confirm="Hapus divisi <?= $esc($d['name']); ?>? Anggota di divisi ini akan dilepas." class="btn btn-xs bg-gradient-danger mb-0 btn-delete">Hapus</a>
                </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Daftar Anggota &amp; Beban Tugas</h6>
          <p class="text-xs text-secondary mb-0">Distribusi divisi dan jumlah tugas aktif tiap anggota</p>
        </div>
        <span class="badge bg-gradient-info"><?= count($members); ?> Anggota</span>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Anggota</th>
                <th class="text-secondary text-xxs font-weight-bolder">Role</th>
                <th class="text-secondary text-xxs font-weight-bolder">Divisi</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Beban Tugas Aktif</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Tugas Selesai</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($members)): ?>
              <tr>
                <td colspan="5" class="text-center text-sm text-secondary py-4">Belum ada anggota terdaftar.</td>
              </tr>
              <?php else: ?>
                <?php foreach ($members as $m):
                  $role_id = (int) $m['role_id'];
                  $role_badge = $role_id === 1 ? 'bg-gradient-primary' : ($role_id === 2 ? 'bg-gradient-info' : 'bg-gradient-secondary');
                  $active_tasks = (int) $m['active_tasks'];
                  $done_tasks   = (int) $m['done_tasks'];
                  $load_badge   = $active_tasks >= 4 ? 'bg-gradient-danger' : ($active_tasks >= 2 ? 'bg-gradient-warning' : 'bg-gradient-success');
                ?>
                <tr>
                  <td class="ps-4">
                    <h6 class="mb-0 text-sm"><?= $esc($m['name']); ?></h6>
                    <p class="text-xs text-secondary mb-0"><?= $esc($m['email']); ?></p>
                  </td>
                  <td>
                    <span class="badge <?= $role_badge; ?>"><?= $esc($m['role_name'] ?? '-'); ?></span>
                  </td>
                  <td style="min-width: 220px;">
                    <?php if ($manager): ?>
                    <form method="post" action="<?= base_url('teams/assign_member'); ?>" class="d-flex align-items-center gap-2">
                      <input type="hidden" name="user_id" value="<?= (int) $m['id']; ?>">
                      <select name="division_id" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">-- Tanpa Divisi --</option>
                        <?php foreach ($divisions as $d): ?>
                        <option value="<?= (int) $d['id']; ?>" <?= ((int) $m['division_id'] === (int) $d['id']) ? 'selected' : ''; ?>>
                          <?= $esc($d['name']); ?>
                        </option>
                        <?php endforeach; ?>
                      </select>
                    </form>
                    <?php else: ?>
                      <span class="text-xs font-weight-bold text-dark"><?= $esc($m['division_name'] ?? 'Tanpa Divisi'); ?></span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <span class="badge <?= $load_badge; ?>"><?= $active_tasks; ?> Aktif</span>
                  </td>
                  <td class="text-center">
                    <span class="text-xs font-weight-bold text-dark"><?= $done_tasks; ?> Selesai</span>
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
