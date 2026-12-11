<?php
$current_uri   = trim(uri_string(), '/');
$grouped_menus = [];
foreach ($menus as $m) {
  $sec = !empty($m['section']) ? $m['section'] : 'Proyek';
  $grouped_menus[$sec][] = $m;
}
if (!isset($grouped_menus['Akun'])) {
  $grouped_menus['Akun'] = [];
}
?>
<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
  <div class="sidenav-header">
    <a class="navbar-brand m-0 d-flex align-items-center" href="<?= base_url('dashboard'); ?>">
      <img src="<?= base_url('assets/img/logo.svg'); ?>" alt="Nusantara Digital" style="height:24px;width:auto;">
      <span class="font-weight-bold text-sm" style="color: #111111;">Nusantara Digital</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0 mb-2">
  <div class="collapse navbar-collapse w-100">
    <ul class="navbar-nav">
      <?php $sec_idx = 0; ?>
      <?php foreach ($grouped_menus as $section_name => $section_menus): ?>
        <?php if ($sec_idx > 0): ?>
        <li class="nav-item">
          <hr class="horizontal dark my-2">
        </li>
        <?php endif; ?>
        <li class="nav-item">
          <h6 class="navbar-heading"><?= html_escape(strtoupper($section_name)); ?></h6>
        </li>
        <?php foreach ($section_menus as $m): ?>
          <?php
            $menu_url = trim($m['url'], '/');
            if ($menu_url === 'projects') {
              $is_active = ($current_uri === 'projects' || $current_uri === 'projects/index');
            } else {
              $is_active = ($current_uri === $menu_url || strpos($current_uri, $menu_url . '/') === 0);
            }
          ?>
          <li class="nav-item">
            <a class="nav-link <?= $is_active ? 'active' : ''; ?>" href="<?= base_url($m['url']); ?>">
              <span class="nav-icon-mono"><?= render_menu_icon(!empty($m['icon']) ? $m['icon'] : $m['url']); ?></span>
              <span class="nav-link-text"><?= html_escape($m['title']); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
        <?php if ($section_name === 'Akun'): ?>
        <li class="nav-item">
          <a class="nav-link" href="<?= base_url('auth/logout'); ?>">
            <span class="nav-icon-mono"><?= render_menu_icon('logout'); ?></span>
            <span class="nav-link-text">Logout</span>
          </a>
        </li>
        <?php endif; ?>
        <?php $sec_idx++; ?>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
