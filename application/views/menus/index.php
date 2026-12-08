<?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success text-white text-sm"><?= $this->session->flashdata('success'); ?></div>
<?php endif; ?>

<div class="row">
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6><?= $edit_menu ? 'Ubah Menu' : 'Tambah Menu Baru'; ?></h6>
      </div>
      <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>
        <form method="post" action="<?= base_url($edit_menu ? 'menus/update/'.$edit_menu['id'] : 'menus/store'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Nama Menu</label>
            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($edit_menu['title'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Segmen URL Controller</label>
            <input type="text" name="url" class="form-control" placeholder="contoh: reports" value="<?= htmlspecialchars($edit_menu['url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Kelas Ikon Nucleo</label>
            <input type="text" name="icon" list="nucleo-icons-list" class="form-control" placeholder="contoh: ni ni-app text-primary" value="<?= htmlspecialchars($edit_menu['icon'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            <datalist id="nucleo-icons-list">
              <option value="ni ni-tv-2 text-primary">
              <option value="ni ni-key-25 text-info">
              <option value="ni ni-circle-08 text-warning">
              <option value="ni ni-single-02 text-dark">
              <option value="ni ni-bullet-list-67 text-success">
              <option value="ni ni-app text-primary">
              <option value="ni ni-chart-bar-32 text-info">
              <option value="ni ni-settings-gear-65 text-secondary">
              <option value="ni ni-folder-17 text-warning">
            </datalist>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Status Menu</label>
            <select name="is_active" class="form-control">
              <option value="1" <?= (($edit_menu['is_active'] ?? 1) == 1) ? 'selected' : ''; ?>>Aktif</option>
              <option value="0" <?= (($edit_menu['is_active'] ?? 1) == 0) ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
          </div>
          <button type="submit" class="btn bg-gradient-primary btn-sm w-100">Simpan</button>
          <?php if ($edit_menu): ?>
            <a href="<?= base_url('menus'); ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card shadow-sm">
      <div class="card-header pb-0"><h6>Daftar Menu Dinamis RBAC</h6></div>
      <div class="card-body px-0 pt-2 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Menu</th>
                <th class="text-secondary text-xxs font-weight-bolder">URL</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($all_menus as $m): ?>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center">
                    <i class="<?= htmlspecialchars($m['icon'], ENT_QUOTES, 'UTF-8'); ?> text-sm me-2"></i>
                    <span class="text-sm font-weight-bold"><?= htmlspecialchars($m['title'], ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                </td>
                <td class="text-sm text-secondary">/<?= htmlspecialchars($m['url'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-center">
                  <span class="badge <?= $m['is_active'] ? 'bg-gradient-success' : 'bg-gradient-secondary'; ?>">
                    <?= $m['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                  </span>
                </td>
                <td class="text-center">
                  <a href="<?= base_url('menus/index/'.$m['id']); ?>" class="btn btn-xs bg-gradient-warning mb-0">Edit</a>
                  <a href="<?= base_url('menus/delete/'.$m['id']); ?>" data-confirm="Hapus menu ini?" class="btn btn-xs bg-gradient-danger mb-0 btn-delete">Hapus</a>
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
