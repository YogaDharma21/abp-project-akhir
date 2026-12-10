<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$selected_role_ids = [];
if ($this->input->post('role_ids') !== NULL) {
  $posted = $this->input->post('role_ids', TRUE);
  if (is_array($posted)) {
    foreach ($posted as $rid) {
      $selected_role_ids[(int) $rid] = TRUE;
    }
  }
} elseif ($edit_menu && isset($menu_role_map[(int) $edit_menu['id']])) {
  $selected_role_ids = $menu_role_map[(int) $edit_menu['id']];
} elseif (!$edit_menu) {
  $selected_role_ids[1] = TRUE;
}
?>

<div class="row g-4">
  <div class="col-lg-4 mb-4">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6 class="font-weight-bolder mb-0"><?= $edit_menu ? 'Ubah Menu' : 'Tambah Menu Baru'; ?></h6>
      </div>
      <div class="card-body">
        <?= validation_errors('<div class="alert alert-danger text-sm">', '</div>'); ?>
        <form method="post" action="<?= base_url($edit_menu ? 'menus/update/' . (int) $edit_menu['id'] : 'menus/store'); ?>">
          <div class="mb-3">
            <label class="form-control-label">Nama Menu</label>
            <input type="text" name="title" class="form-control" maxlength="50" value="<?= $esc(set_value('title', $edit_menu['title'] ?? '')); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Segmen URL Controller</label>
            <input type="text" name="url" class="form-control" maxlength="50" placeholder="contoh: projects/board" value="<?= $esc(set_value('url', $edit_menu['url'] ?? '')); ?>" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Status Menu</label>
            <?php $cur_active = (int) set_value('is_active', $edit_menu['is_active'] ?? 1); ?>
            <select name="is_active" class="form-select">
              <option value="1" <?= $cur_active === 1 ? 'selected' : ''; ?>>Aktif</option>
              <option value="0" <?= $cur_active === 0 ? 'selected' : ''; ?>>Nonaktif</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-control-label d-block mb-2">Hak Akses Role</label>
            <?php foreach ($roles as $r):
              $rid     = (int) $r['id'];
              $checked = !empty($selected_role_ids[$rid]);
              $locked  = ($edit_menu && $rid === 1 && in_array($edit_menu['url'], ['menus', 'roles'], TRUE));
            ?>
            <div class="form-check mb-1">
              <input class="form-check-input"
                     type="checkbox"
                     name="role_ids[]"
                     value="<?= $rid; ?>"
                     id="roleCheck<?= $rid; ?>"
                     <?= $checked ? 'checked' : ''; ?>
                     <?= $locked ? 'onclick="return false;"' : ''; ?>>
              <label class="form-check-label text-sm" for="roleCheck<?= $rid; ?>">
                <?= $esc($r['role_name']); ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
          <button type="submit" class="btn bg-gradient-dark btn-sm w-100 mb-0">Simpan</button>
          <?php if ($edit_menu): ?>
            <a href="<?= base_url('menus'); ?>" class="btn btn-outline-secondary btn-sm w-100 mt-2 mb-0">Batal</a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header pb-0">
        <h6 class="font-weight-bolder mb-0">Daftar Menu &amp; Kontrol Role</h6>
      </div>
      <div class="card-body px-0 pt-2 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Menu</th>
                <th class="text-secondary text-xxs font-weight-bolder">URL</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
                <?php foreach ($roles as $r): ?>
                  <th class="text-secondary text-xxs font-weight-bolder text-center"><?= $esc($r['role_name']); ?></th>
                <?php endforeach; ?>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($all_menus as $m):
                $mid = (int) $m['id'];
              ?>
              <tr>
                <td class="ps-4">
                  <span class="text-sm font-weight-bold text-dark"><?= $esc($m['title']); ?></span>
                </td>
                <td class="text-sm text-secondary">/<?= $esc($m['url']); ?></td>
                <td class="text-center">
                  <span class="badge <?= $m['is_active'] ? 'bg-gradient-dark' : 'bg-gradient-secondary'; ?>">
                    <?= $m['is_active'] ? 'Aktif' : 'Nonaktif'; ?>
                  </span>
                </td>
                <?php foreach ($roles as $r):
                  $rid        = (int) $r['id'];
                  $has_access = !empty($menu_role_map[$mid][$rid]);
                  $is_locked  = ($rid === 1 && in_array($m['url'], ['menus', 'roles'], TRUE));
                ?>
                <td class="text-center">
                  <?php if ($is_locked): ?>
                    <span class="badge bg-gradient-dark" title="Wajib aktif untuk Administrator">Aktif</span>
                  <?php else: ?>
                    <a href="<?= base_url('menus/toggle_role/' . $mid . '/' . $rid); ?>"
                       class="btn btn-xs mb-0 <?= $has_access ? 'bg-gradient-dark' : 'btn-outline-secondary'; ?>">
                      <?= $has_access ? 'Aktif' : 'Nonaktif'; ?>
                    </a>
                  <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <td class="text-center">
                  <a href="<?= base_url('menus/index/' . $mid); ?>" class="btn btn-xs btn-outline-dark mb-0">Edit</a>
                  <a href="<?= base_url('menus/delete/' . $mid); ?>" data-confirm="Hapus menu <?= $esc($m['title']); ?>?" class="btn btn-xs btn-outline-secondary mb-0 btn-delete">Hapus</a>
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
