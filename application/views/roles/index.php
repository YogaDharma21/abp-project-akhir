<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<div class="row">
  <div class="col-md-4">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6><?= $edit_role ? 'Ubah Role' : 'Tambah Role Baru'; ?></h6>
      </div>
      <div class="card-body">
        <form method="post" action="<?= base_url($edit_role ? 'roles/update/'.$edit_role['id'] : 'roles/store'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Nama Role</label>
            <input type="text" name="role_name" class="form-control" value="<?= html_escape($edit_role['role_name'] ?? ''); ?>" required>
          </div>
          <button type="submit" class="btn btn-dark btn-sm w-100">Simpan</button>
          <?php if ($edit_role): ?>
            <a href="<?= base_url('roles'); ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header pb-0"><h6>Daftar Role RBAC</h6></div>
      <div class="card-body px-0 pt-0 pb-2">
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
              <td class="ps-4 text-sm font-weight-bold text-dark"><?= html_escape($r['role_name']); ?></td>
              <td class="text-center">
                <a href="<?= base_url('roles/access/'.$r['id']); ?>" class="btn btn-xs btn-dark mb-0">Hak Akses</a>
                <a href="<?= base_url('roles/index/'.$r['id']); ?>" class="btn btn-xs btn-outline-dark mb-0">Edit</a>
                <?php if ($r['id'] != 1): ?>
                  <a href="<?= base_url('roles/delete/'.$r['id']); ?>" data-confirm="Hapus role ini?" class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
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
