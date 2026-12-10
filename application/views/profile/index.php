<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger text-sm"><?= $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<?php
  $user_name = trim($user['name'] ?? '');
  $name_parts = $user_name !== '' ? preg_split('/\s+/', $user_name) : [];
  $initials = '';
  if (!empty($name_parts[0])) {
    $initials .= strtoupper(substr($name_parts[0], 0, 1));
  }
  if (count($name_parts) > 1 && !empty($name_parts[1])) {
    $initials .= strtoupper(substr($name_parts[1], 0, 1));
  }
  if ($initials === '') {
    $initials = 'U';
  }
?>

<div class="row">
  <div class="col-md-5 mb-4">
    <div class="card">
      <div class="card-body pt-4">
        <div class="text-center">
          <div class="avatar-mono mx-auto mb-3"><?= html_escape($initials); ?></div>
          <h5 class="mb-1"><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
          <p class="text-sm text-secondary mb-3"><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
          <span class="badge bg-dark text-white me-1"><?= htmlspecialchars($role['role_name'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="badge <?= !empty($user['is_active']) ? 'bg-dark text-white' : 'bg-light text-dark border'; ?>">
            <?= !empty($user['is_active']) ? 'Aktif' : 'Nonaktif'; ?>
          </span>
        </div>
        <hr class="horizontal dark my-4">
        <div class="text-sm">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-secondary">ID Pengguna</span>
            <span class="font-weight-bold">#<?= (int) ($user['id'] ?? 0); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-secondary">Nama Lengkap</span>
            <span class="font-weight-bold"><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-secondary">Email</span>
            <span class="font-weight-bold"><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Divisi</span>
            <span class="font-weight-bold"><?= htmlspecialchars($division['name'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>
      </div>
      <div class="card-footer bg-transparent border-top pt-3">
        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-outline-dark btn-sm w-100 mb-0">Logout</a>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card">
      <div class="card-header pb-0">
        <h6 class="mb-0">Ganti Password</h6>
      </div>
      <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger text-sm">', '</div>'); ?>
        <form method="post" action="<?= base_url('profile/update_password'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Password Lama</label>
            <input type="password" name="current_password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Password Baru (Minimal 6 karakter)</label>
            <input type="password" name="new_password" class="form-control" minlength="6" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_password" class="form-control" minlength="6" required>
          </div>
          <button type="submit" class="btn btn-dark btn-sm mb-0">Perbarui Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
