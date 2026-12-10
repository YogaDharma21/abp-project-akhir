<div class="card shadow-sm col-md-8">
  <div class="card-header pb-0"><h6><?= $title; ?></h6></div>
  <div class="card-body">
    <?= validation_errors('<div class="alert alert-danger text-sm">', '</div>'); ?>
    <form method="post" action="<?= base_url($user ? 'users/update/'.$user['id'] : 'users/store'); ?>">
      <div class="mb-3">
        <label class="form-control-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control" value="<?= html_escape($user['name'] ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= html_escape($user['email'] ?? ''); ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Password <?= $user ? '(Kosongkan jika tidak diubah)' : ''; ?></label>
        <input type="password" name="password" class="form-control" <?= $user ? '' : 'required'; ?>>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Role Akses (RBAC)</label>
        <select name="role_id" class="form-control" required>
          <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id']; ?>" <?= (($user['role_id'] ?? '') == $r['id']) ? 'selected' : ''; ?>>
              <?= html_escape($r['role_name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Divisi</label>
        <select name="division_id" class="form-control">
          <option value="">-- Pilih Divisi --</option>
          <?php foreach ($divisions as $d): ?>
            <option value="<?= $d['id']; ?>" <?= (($user['division_id'] ?? '') == $d['id']) ? 'selected' : ''; ?>>
              <?= html_escape($d['name']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-control-label">Status Akun</label>
        <select name="is_active" class="form-control">
          <option value="1" <?= (($user['is_active'] ?? 1) == 1) ? 'selected' : ''; ?>>Aktif</option>
          <option value="0" <?= (($user['is_active'] ?? 1) == 0) ? 'selected' : ''; ?>>Nonaktif</option>
        </select>
      </div>
      <button type="submit" class="btn btn-dark btn-sm">Simpan User</button>
      <a href="<?= base_url('users'); ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </form>
  </div>
</div>
