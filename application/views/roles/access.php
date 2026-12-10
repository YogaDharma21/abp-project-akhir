<div class="card shadow-sm">
  <div class="card-header pb-0 d-flex justify-content-between align-items-center">
    <h6>Matriks Hak Akses Role: <span class="text-dark font-weight-bolder"><?= html_escape($role['role_name']); ?></span></h6>
    <a href="<?= base_url('roles'); ?>" class="btn btn-sm btn-outline-secondary mb-0">Kembali</a>
  </div>
  <div class="card-body px-0 pt-2 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-secondary text-xxs font-weight-bolder ps-4">Menu / Modul</th>
            <th class="text-secondary text-xxs font-weight-bolder">Segmen URL</th>
            <th class="text-secondary text-xxs font-weight-bolder text-center">Status Akses</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($all_menus as $m): ?>
          <tr>
            <td class="ps-4 text-sm font-weight-bold"><?= html_escape($m['title']); ?></td>
            <td class="text-sm text-secondary">/<?= html_escape($m['url']); ?></td>
            <td class="text-center">
              <a href="<?= base_url('roles/toggle/'.$role['id'].'/'.$m['id']); ?>"
                 class="btn btn-sm mb-0 <?= has_access($role['id'], $m['id']) ? 'btn-dark' : 'btn-outline-secondary'; ?>">
                <?= has_access($role['id'], $m['id']) ? 'Diizinkan' : 'Diblokir'; ?>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
