<main class="main-content position-relative border-radius-lg">
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl">
    <div class="container-fluid py-1 px-3">
      <div>
        <span class="text-white text-xxs opacity-8 d-block">PT Nusantara Digital / SINKRO Manajemen Proyek</span>
        <h6 class="font-weight-bolder text-white mb-0"><?= html_escape($title); ?></h6>
      </div>
      <div class="d-flex align-items-center">
        <span class="text-white text-sm me-3"><?= html_escape($this->session->userdata('name')); ?></span>
        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-sm bg-gradient-danger mb-0">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container-fluid py-4">
