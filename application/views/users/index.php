<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<div class="card shadow-sm">
  <div class="card-header pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <h6 class="font-weight-bolder mb-0">Daftar Pengguna Sistem</h6>
      <p class="text-xs text-secondary mb-0">Kelola akun, role RBAC, dan penugasan divisi pengguna</p>
    </div>
    <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddUser">+ Tambah User</button>
  </div>
  <div class="card-body px-0 pt-2 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-secondary text-xxs font-weight-bolder ps-4">Nama &amp; Email</th>
            <th class="text-secondary text-xxs font-weight-bolder">Role</th>
            <th class="text-secondary text-xxs font-weight-bolder">Divisi</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td class="ps-4">
              <h6 class="mb-0 text-sm"><?= $esc($u['name']); ?></h6>
              <p class="text-xs text-secondary mb-0"><?= $esc($u['email']); ?></p>
            </td>
            <td><span class="badge bg-light text-dark border"><?= $esc($u['role_name']); ?></span></td>
            <td><span class="text-xs font-weight-bold text-dark"><?= $esc($u['division_name'] ?? '-'); ?></span></td>
            <td class="text-center">
              <span class="badge <?= $u['is_active'] ? 'bg-dark text-white' : 'bg-light text-dark border'; ?>">
                <?= $u['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
              </span>
            </td>
            <td class="text-center">
              <button type="button"
                      class="btn btn-xs btn-outline-dark mb-0 btn-edit-user"
                      data-id="<?= (int) $u['id']; ?>"
                      data-name="<?= $esc($u['name']); ?>"
                      data-email="<?= $esc($u['email']); ?>"
                      data-role-id="<?= (int) $u['role_id']; ?>"
                      data-division-id="<?= $esc($u['division_id'] ?? ''); ?>"
                      data-is-active="<?= (int) $u['is_active']; ?>">
                Edit
              </button>
              <?php if ((int) $u['id'] !== (int) $this->session->userdata('user_id')): ?>
                <a href="<?= base_url('users/delete/' . (int) $u['id']); ?>" data-confirm="Hapus user <?= $esc($u['name']); ?>?" class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form method="post" id="userForm" action="<?= base_url('users/store'); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="userModalLabel">Tambah User Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-control-label">Nama Lengkap</label>
              <input type="text" name="name" id="userName" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Email</label>
              <input type="email" name="email" id="userEmail" class="form-control" maxlength="100" required>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">
                Password <span class="text-secondary font-weight-normal text-xs" id="userPasswordHint">(Minimal 6 karakter)</span>
              </label>
              <input type="password" name="password" id="userPassword" class="form-control" minlength="6" required>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Role Akses (RBAC)</label>
              <select name="role_id" id="userRole" class="form-select" required>
                <?php foreach ($roles as $r): ?>
                  <option value="<?= (int) $r['id']; ?>"><?= $esc($r['role_name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Divisi</label>
              <select name="division_id" id="userDivision" class="form-select">
                <option value="">-- Tanpa Divisi --</option>
                <?php foreach ($divisions as $d): ?>
                  <option value="<?= (int) $d['id']; ?>"><?= $esc($d['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-control-label">Status Akun</label>
              <select name="is_active" id="userActive" class="form-select">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="userSubmitBtn">Simpan User</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('userModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  var modal        = new bootstrap.Modal(modalEl);
  var form         = document.getElementById('userForm');
  var modalLabel   = document.getElementById('userModalLabel');
  var submitBtn    = document.getElementById('userSubmitBtn');
  var nameInput    = document.getElementById('userName');
  var emailInput   = document.getElementById('userEmail');
  var passInput    = document.getElementById('userPassword');
  var passHint     = document.getElementById('userPasswordHint');
  var roleSelect   = document.getElementById('userRole');
  var divSelect    = document.getElementById('userDivision');
  var activeSelect = document.getElementById('userActive');
  var storeUrl     = <?= json_encode(base_url('users/store')); ?>;
  var updateBase   = <?= json_encode(base_url('users/update/')); ?>;

  var addBtn = document.getElementById('btnAddUser');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      form.setAttribute('action', storeUrl);
      modalLabel.textContent = 'Tambah User Baru';
      submitBtn.textContent  = 'Simpan User';
      nameInput.value        = '';
      emailInput.value       = '';
      passInput.value        = '';
      passInput.required     = true;
      passInput.placeholder  = '';
      passHint.textContent   = '(Minimal 6 karakter)';
      if (roleSelect.options.length > 0) {
        roleSelect.selectedIndex = 0;
      }
      divSelect.value        = '';
      activeSelect.value     = '1';
      modal.show();
    });
  }

  document.querySelectorAll('.btn-edit-user').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      form.setAttribute('action', updateBase + id);
      modalLabel.textContent = 'Ubah Data User';
      submitBtn.textContent  = 'Perbarui User';
      nameInput.value        = btn.getAttribute('data-name') || '';
      emailInput.value       = btn.getAttribute('data-email') || '';
      passInput.value        = '';
      passInput.required     = false;
      passInput.placeholder  = 'Kosongkan jika tidak diubah';
      passHint.textContent   = '(Kosongkan jika tidak diubah)';
      roleSelect.value       = btn.getAttribute('data-role-id') || '';
      divSelect.value        = btn.getAttribute('data-division-id') || '';
      activeSelect.value     = btn.getAttribute('data-is-active') || '1';
      modal.show();
    });
  });
});
</script>
