<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$manager = is_manager();
?>

<div class="card shadow-sm mb-4">
  <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h6 class="font-weight-bolder mb-0">Divisi Kerja</h6>
      <p class="text-xs text-secondary mb-0">Kelola struktur divisi dan distribusi anggota tim</p>
    </div>
    <?php if ($manager): ?>
    <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddDivision">
      + Tambah Divisi
    </button>
    <?php endif; ?>
  </div>
</div>

<div class="row g-4 mb-4">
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
    <div class="col-xl-4 col-md-6">
      <div class="card shadow-sm h-100">
        <div class="card-body d-flex flex-column">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <h6 class="font-weight-bolder mb-0 text-dark"><?= $esc($d['name']); ?></h6>
            <span class="badge bg-dark text-white"><?= (int) $d['member_count']; ?> Anggota</span>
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
              <button type="button"
                      class="btn btn-xs btn-outline-dark mb-0 btn-edit-division"
                      data-id="<?= (int) $d['id']; ?>"
                      data-name="<?= $esc($d['name']); ?>"
                      data-description="<?= $esc($d['description'] ?? ''); ?>">
                Edit
              </button>
              <a href="<?= base_url('teams/delete/' . (int) $d['id']); ?>" data-confirm="Hapus divisi <?= $esc($d['name']); ?>? Anggota di divisi ini akan dilepas." class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

<div class="row g-4">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Daftar Anggota &amp; Beban Tugas</h6>
          <p class="text-xs text-secondary mb-0">Distribusi divisi dan jumlah tugas aktif tiap anggota</p>
        </div>
        <span class="badge bg-light text-dark border"><?= count($members); ?> Anggota</span>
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
                  $role_badge = $role_id === 1 ? 'bg-dark text-white' : 'bg-light text-dark border';
                  $active_tasks = (int) $m['active_tasks'];
                  $done_tasks   = (int) $m['done_tasks'];
                  $load_badge   = $active_tasks >= 4 ? 'bg-dark text-white' : 'bg-light text-dark border';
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

<?php if ($manager): ?>
<div class="modal fade" id="divisionModal" tabindex="-1" aria-labelledby="divisionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="divisionForm" action="<?= base_url('teams/store'); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="divisionModalLabel">Tambah Divisi Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-control-label">Nama Divisi</label>
            <input type="text" name="name" id="divisionName" class="form-control" maxlength="100" required>
          </div>
          <div class="mb-0">
            <label class="form-control-label">Deskripsi</label>
            <textarea name="description" id="divisionDescription" class="form-control" rows="3" placeholder="Fokus dan tanggung jawab divisi"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="divisionSubmitBtn">Simpan Divisi</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('divisionModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  var modal       = new bootstrap.Modal(modalEl);
  var form        = document.getElementById('divisionForm');
  var modalLabel  = document.getElementById('divisionModalLabel');
  var submitBtn   = document.getElementById('divisionSubmitBtn');
  var nameInput   = document.getElementById('divisionName');
  var descInput   = document.getElementById('divisionDescription');
  var storeUrl    = <?= json_encode(base_url('teams/store')); ?>;
  var updateBase  = <?= json_encode(base_url('teams/update/')); ?>;

  var addBtn = document.getElementById('btnAddDivision');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      form.setAttribute('action', storeUrl);
      modalLabel.textContent = 'Tambah Divisi Baru';
      submitBtn.textContent  = 'Simpan Divisi';
      nameInput.value        = '';
      descInput.value        = '';
      modal.show();
    });
  }

  document.querySelectorAll('.btn-edit-division').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      form.setAttribute('action', updateBase + id);
      modalLabel.textContent = 'Ubah Divisi';
      submitBtn.textContent  = 'Perbarui Divisi';
      nameInput.value        = btn.getAttribute('data-name') || '';
      descInput.value        = btn.getAttribute('data-description') || '';
      modal.show();
    });
  });

  <?php if (!empty($edit_division)): ?>
  form.setAttribute('action', updateBase + <?= (int) $edit_division['id']; ?>);
  modalLabel.textContent = 'Ubah Divisi';
  submitBtn.textContent  = 'Perbarui Divisi';
  nameInput.value        = <?= json_encode((string) $edit_division['name']); ?>;
  descInput.value        = <?= json_encode((string) ($edit_division['description'] ?? '')); ?>;
  modal.show();
  <?php endif; ?>
});
</script>
<?php endif; ?>
