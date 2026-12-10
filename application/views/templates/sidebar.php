<?php $current_uri = trim(uri_string(), '/'); ?>
<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
  <div class="sidenav-header">
    <a class="navbar-brand m-0 d-flex align-items-center" href="<?= base_url('dashboard'); ?>">
      <span class="font-weight-bold text-sm" style="color: #111111;">Nusantara Digital</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse w-auto">
    <ul class="navbar-nav">
      <?php foreach ($menus as $m): ?>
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
          <span class="nav-link-text"><?= html_escape($m['title']); ?></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
