<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<div class="card shadow-sm">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6>Daftar Pengguna Sistem</h6>
    <a href="<?= base_url('users/create'); ?>" class="btn btn-sm bg-gradient-primary mb-0">+ Tambah User</a>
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
              <h6 class="mb-0 text-sm"><?= html_escape($u['name']); ?></h6>
              <p class="text-xs text-secondary mb-0"><?= html_escape($u['email']); ?></p>
            </td>
            <td><span class="badge bg-gradient-info"><?= html_escape($u['role_name']); ?></span></td>
            <td><span class="text-xs font-weight-bold text-dark"><?= html_escape($u['division_name'] ?? '-'); ?></span></td>
            <td class="text-center">
              <span class="badge <?= $u['is_active'] ? 'bg-gradient-success' : 'bg-gradient-secondary'; ?>">
                <?= $u['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
              </span>
            </td>
            <td class="text-center">
              <a href="<?= base_url('users/edit/'.$u['id']); ?>" class="btn btn-xs bg-gradient-warning mb-0">Edit</a>
              <?php if ($u['id'] != $this->session->userdata('user_id')): ?>
                <a href="<?= base_url('users/delete/'.$u['id']); ?>" data-confirm="Hapus user ini?" class="btn btn-xs bg-gradient-danger mb-0 btn-delete">Hapus</a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
