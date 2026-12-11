<?php
$esc = static function ($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
$sections = ['Proyek', 'Tim & Kinerja', 'Administrasi', 'Akun'];
?>

<div class="row">
  <div class="col-12">
    <div class="card shadow-sm">
      <div class="card-header pb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
          <h6 class="font-weight-bolder mb-0">Daftar Menu &amp; Kontrol Role</h6>
          <p class="text-xs text-secondary mb-0">Atur struktur navigasi sidebar dan hak akses tiap role</p>
        </div>
        <button type="button" class="btn btn-sm btn-dark mb-0" id="btnAddMenu">+ Tambah Menu</button>
      </div>
      <div class="card-body px-0 pt-2 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-secondary text-xxs font-weight-bolder ps-4">Menu</th>
                <th class="text-secondary text-xxs font-weight-bolder">URL</th>
                <th class="text-secondary text-xxs font-weight-bolder">Bagian</th>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Status</th>
                <?php foreach ($roles as $r): ?>
                  <th class="text-secondary text-xxs font-weight-bolder text-center"><?= $esc($r['role_name']); ?></th>
                <?php endforeach; ?>
                <th class="text-secondary text-xxs font-weight-bolder text-center">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($all_menus as $m):
                $mid        = (int) $m['id'];
                $role_ids   = array_keys($menu_role_map[$mid] ?? []);
                $section    = !empty($m['section']) ? $m['section'] : 'Proyek';
              ?>
              <tr>
                <td class="ps-4">
                  <div class="d-flex align-items-center gap-2">
                    <span class="nav-icon-mono text-dark"><?= render_menu_icon(!empty($m['icon']) ? $m['icon'] : $m['url']); ?></span>
                    <span class="text-sm font-weight-bold text-dark"><?= $esc($m['title']); ?></span>
                  </div>
                </td>
                <td class="text-sm text-secondary">/<?= $esc($m['url']); ?></td>
                <td>
                  <span class="badge bg-light text-dark border"><?= $esc($section); ?></span>
                </td>
                <td class="text-center">
                  <span class="badge <?= $m['is_active'] ? 'bg-dark text-white' : 'bg-light text-dark border'; ?>">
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
                    <span class="badge bg-dark text-white" title="Wajib aktif untuk Administrator">Aktif</span>
                  <?php else: ?>
                    <a href="<?= base_url('menus/toggle_role/' . $mid . '/' . $rid); ?>"
                       class="btn btn-xs mb-0 <?= $has_access ? 'bg-gradient-dark' : 'btn-outline-secondary'; ?>">
                      <?= $has_access ? 'Aktif' : 'Nonaktif'; ?>
                    </a>
                  <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <td class="text-center">
                  <button type="button"
                          class="btn btn-xs btn-outline-dark mb-0 btn-edit-menu"
                          data-id="<?= $mid; ?>"
                          data-title="<?= $esc($m['title']); ?>"
                          data-url="<?= $esc($m['url']); ?>"
                          data-icon="<?= $esc($m['icon'] ?? ''); ?>"
                          data-section="<?= $esc($section); ?>"
                          data-is-active="<?= (int) $m['is_active']; ?>"
                          data-roles="<?= $esc(implode(',', $role_ids)); ?>">
                    Edit
                  </button>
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

<div class="modal fade" id="menuModal" tabindex="-1" aria-labelledby="menuModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" id="menuForm" action="<?= base_url('menus/store'); ?>">
        <div class="modal-header">
          <h6 class="modal-title font-weight-bolder" id="menuModalLabel">Tambah Menu Baru</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-control-label">Nama Menu</label>
            <input type="text" name="title" id="menuTitle" class="form-control" maxlength="50" required>
          </div>
          <div class="mb-3">
            <label class="form-control-label">Segmen URL Controller</label>
            <input type="text" name="url" id="menuUrl" class="form-control" maxlength="50" placeholder="contoh: projects/board" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-control-label">Bagian Sidebar</label>
              <select name="section" id="menuSection" class="form-select" required>
                <?php foreach ($sections as $sec): ?>
                  <option value="<?= $esc($sec); ?>"><?= $esc($sec); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-control-label">Ikon Menu</label>
              <select name="icon" id="menuIcon" class="form-select">
                <option value="">Otomatis (URL)</option>
                <option value="layout">Dashboard</option>
                <option value="folder">Proyek</option>
                <option value="kanban">Kanban</option>
                <option value="teams">Tim &amp; Divisi</option>
                <option value="chart">Evaluasi</option>
                <option value="shield">Role</option>
                <option value="user-cog">Pengguna</option>
                <option value="list">Daftar Menu</option>
                <option value="user">Profil</option>
                <option value="grid">Umum</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-control-label">Status Menu</label>
              <select name="is_active" id="menuActive" class="form-select">
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
              </select>
            </div>
          </div>
          <div class="mb-0">
            <label class="form-control-label d-block mb-2">Hak Akses Role</label>
            <?php foreach ($roles as $r):
              $rid = (int) $r['id'];
            ?>
            <div class="form-check mb-1">
              <input class="form-check-input menu-role-check"
                     type="checkbox"
                     name="role_ids[]"
                     value="<?= $rid; ?>"
                     id="menuRoleCheck<?= $rid; ?>">
              <label class="form-check-label text-sm" for="menuRoleCheck<?= $rid; ?>">
                <?= $esc($r['role_name']); ?>
              </label>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-outline-secondary mb-0" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-sm btn-dark mb-0" id="menuSubmitBtn">Simpan Menu</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var modalEl = document.getElementById('menuModal');
  if (!modalEl || typeof bootstrap === 'undefined') return;
  if (modalEl.parentElement !== document.body) {
    document.body.appendChild(modalEl);
  }

  var modal        = new bootstrap.Modal(modalEl);
  var form         = document.getElementById('menuForm');
  var modalLabel   = document.getElementById('menuModalLabel');
  var submitBtn    = document.getElementById('menuSubmitBtn');
  var titleInput   = document.getElementById('menuTitle');
  var urlInput     = document.getElementById('menuUrl');
  var iconInput    = document.getElementById('menuIcon');
  var sectionInput = document.getElementById('menuSection');
  var activeInput  = document.getElementById('menuActive');
  var roleChecks   = document.querySelectorAll('.menu-role-check');
  var storeUrl     = <?= json_encode(base_url('menus/store')); ?>;
  var updateBase   = <?= json_encode(base_url('menus/update/')); ?>;

  function applyRoles(roleIds, isCoreAdminMenu) {
    var set = {};
    roleIds.forEach(function (rid) {
      if (rid !== '') set[String(rid)] = true;
    });
    roleChecks.forEach(function (cb) {
      var val = cb.value;
      if (val === '1' && isCoreAdminMenu) {
        cb.checked = true;
        cb.onclick = function () { return false; };
      } else {
        cb.checked = !!set[val];
        cb.onclick = null;
      }
    });
  }

  var addBtn = document.getElementById('btnAddMenu');
  if (addBtn) {
    addBtn.addEventListener('click', function () {
      form.setAttribute('action', storeUrl);
      modalLabel.textContent = 'Tambah Menu Baru';
      submitBtn.textContent  = 'Simpan Menu';
      titleInput.value       = '';
      urlInput.value         = '';
      iconInput.value        = '';
      sectionInput.value     = 'Proyek';
      activeInput.value      = '1';
      applyRoles(['1'], false);
      modal.show();
    });
  }

  document.querySelectorAll('.btn-edit-menu').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var id       = btn.getAttribute('data-id');
      var urlVal   = btn.getAttribute('data-url') || '';
      var rolesStr = btn.getAttribute('data-roles') || '';
      var isCore   = (urlVal === 'menus' || urlVal === 'roles');

      form.setAttribute('action', updateBase + id);
      modalLabel.textContent = 'Ubah Menu';
      submitBtn.textContent  = 'Perbarui Menu';
      titleInput.value       = btn.getAttribute('data-title') || '';
      urlInput.value         = urlVal;
      iconInput.value        = btn.getAttribute('data-icon') || '';
      sectionInput.value     = btn.getAttribute('data-section') || 'Proyek';
      activeInput.value      = btn.getAttribute('data-is-active') || '1';
      applyRoles(rolesStr ? rolesStr.split(',') : [], isCore);
      modal.show();
    });
  });

  <?php if (!empty($edit_menu)):
    $edit_mid   = (int) $edit_menu['id'];
    $edit_roles = array_map('strval', array_keys($menu_role_map[$edit_mid] ?? []));
    $edit_core  = in_array($edit_menu['url'], ['menus', 'roles'], TRUE);
  ?>
  form.setAttribute('action', updateBase + <?= $edit_mid; ?>);
  modalLabel.textContent = 'Ubah Menu';
  submitBtn.textContent  = 'Perbarui Menu';
  titleInput.value       = <?= json_encode((string) $edit_menu['title']); ?>;
  urlInput.value         = <?= json_encode((string) $edit_menu['url']); ?>;
  iconInput.value        = <?= json_encode((string) ($edit_menu['icon'] ?? '')); ?>;
  sectionInput.value     = <?= json_encode(!empty($edit_menu['section']) ? $edit_menu['section'] : 'Proyek'); ?>;
  activeInput.value      = <?= json_encode((string) $edit_menu['is_active']); ?>;
  applyRoles(<?= json_encode($edit_roles); ?>, <?= $edit_core ? 'true' : 'false'; ?>);
  modal.show();
  <?php endif; ?>
});
</script>
