<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h6 class="font-weight-bolder mb-0">Daftar Role RBAC</h6>
          <p class="text-xs text-secondary mb-0">Kelola peran pengguna dan pengaturan hak akses menu</p>
        </div>
        <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddRole">+ Tambah Role</button>
      </div>
      <div class="card-body px-0 pt-2 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Nama Role</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($roles as $r): ?>
              <tr>
                <td class="ps-4 text-sm font-weight-bold text-dark"><?= $esc($r['role_name']); ?></td>
                <td class="text-center">
                  <a href="<?= base_url('roles/access/' . (int) $r['id']); ?>" class="btn btn-xs btn-dark mb-0">Hak Akses</a>
                  <button type="button"
                          class="btn btn-xs btn-outline-dark mb-0 btn-edit-role"
                          data-id="<?= (int) $r['id']; ?>"
                          data-name="<?= $esc($r['role_name']); ?>">
                    Edit
                  </button>
                  <?php if ((int) $r['id'] !== 1): ?>
                    <a href="<?= base_url('roles/delete/' . (int) $r['id']); ?>" data-confirm="Hapus role <?= $esc($r['role_name']); ?>?" class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="roleModal" tabindex="-1" aria-labelledby="roleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="roleForm" action="<?= base_url('roles/store'); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="roleModalLabel">Tambah Role Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-0">
            <label class="form-control-label">Nama Role</label>
            <input type="text" name="role_name" id="roleName" class="form-control" maxlength="50" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="roleSubmitBtn">Simpan Role</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('roleModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  var modal      = new bootstrap.Modal(modalEl);
  var form       = document.getElementById('roleForm');
  var modalLabel = document.getElementById('roleModalLabel');
  var submitBtn  = document.getElementById('roleSubmitBtn');
  var nameInput  = document.getElementById('roleName');
  var storeUrl   = <?= json_encode(base_url('roles/store')); ?>;
  var updateBase = <?= json_encode(base_url('roles/update/')); ?>;

  var addBtn = document.getElementById('btnAddRole');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      form.setAttribute('action', storeUrl);
      modalLabel.textContent = 'Tambah Role Baru';
      submitBtn.textContent  = 'Simpan Role';
      nameInput.value        = '';
      modal.show();
    });
  }

  document.querySelectorAll('.btn-edit-role').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id = btn.getAttribute('data-id');
      form.setAttribute('action', updateBase + id);
      modalLabel.textContent = 'Ubah Role';
      submitBtn.textContent  = 'Perbarui Role';
      nameInput.value        = btn.getAttribute('data-name') || '';
      modal.show();
    });
  });

  <?php if (!empty($edit_role)): ?>
  form.setAttribute('action', updateBase + <?= (int) $edit_role['id']; ?>);
  modalLabel.textContent = 'Ubah Role';
  submitBtn.textContent  = 'Perbarui Role';
  nameInput.value        = <?= json_encode((string) $edit_role['role_name']); ?>;
  modal.show();
  <?php endif; ?>
});
</script>
