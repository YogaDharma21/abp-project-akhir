<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
  <div class="sidenav-header">
    <a class="navbar-brand m-0 d-flex align-items-center" href="<?= base_url('dashboard'); ?>">
      <img src="<?= base_url('assets/img/logo-ct-dark.png'); ?>" class="navbar-brand-img h-100" alt="logo">
      <div class="ms-2 lh-1">
        <span class="font-weight-bold text-xs d-block">PT Nusantara Digital</span>
        <span class="text-xxs text-secondary d-block mt-1">SINKRO Manajemen Proyek</span>
      </div>
    </a>
  </div>
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse w-auto">
    <ul class="navbar-nav">
      <?php foreach ($menus as $m): ?>
      <li class="nav-item">
        <a class="nav-link <?= ($this->uri->segment(1) == $m['url']) ? 'active' : ''; ?>" href="<?= base_url($m['url']); ?>">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="<?= $m['icon']; ?> text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1"><?= $m['title']; ?></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </div>
</aside>
