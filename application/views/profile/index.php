<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger text-white text-sm"><?= $this->session->flashdata('error'); ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-5 mb-4">
    <div class="card card-profile shadow-sm">
      <img src="<?= base_url('assets/img/bg-profile.jpg'); ?>" alt="Profile Cover" class="card-img-top">
      <div class="row justify-content-center">
        <div class="col-4 col-lg-4 order-lg-2">
          <div class="mt-n4 mt-lg-n6 mb-4 mb-lg-0">
            <img src="<?= base_url('assets/img/bruce-mars.jpg'); ?>" alt="Avatar" class="rounded-circle img-fluid border border-2 border-white">
          </div>
        </div>
      </div>
      <div class="card-body pt-3">
        <div class="text-center mt-2">
          <h5 class="mb-1"><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></h5>
          <p class="text-sm text-secondary mb-2"><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></p>
          <span class="badge bg-gradient-info me-1"><?= htmlspecialchars($role['role_name'] ?? '-', ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="badge <?= !empty($user['is_active']) ? 'bg-gradient-success' : 'bg-gradient-secondary'; ?>">
            <?= !empty($user['is_active']) ? 'Aktif' : 'Nonaktif'; ?>
          </span>
        </div>
        <hr class="horizontal dark my-3">
        <div class="text-sm">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-secondary">ID Pengguna</span>
            <span class="font-weight-bold">#<?= (int) ($user['id'] ?? 0); ?></span>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span class="text-secondary">Nama Lengkap</span>
            <span class="font-weight-bold"><?= htmlspecialchars($user['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-secondary">Email</span>
            <span class="font-weight-bold"><?= htmlspecialchars($user['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6>Ganti Password</h6>
      </div>
      <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>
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
          <button type="submit" class="btn bg-gradient-primary btn-sm mb-0">Perbarui Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
