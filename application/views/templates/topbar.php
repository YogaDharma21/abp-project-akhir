<main class="main-content position-relative border-radius-lg">
  <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none" style="border-bottom: 1px solid #e5e7eb;">
    <div class="container-fluid py-2 px-3">
      <div>
        <span class="text-xs d-block" style="color: #6b7280;">Nusantara Digital</span>
        <h6 class="font-weight-bolder mb-0" style="color: #111111;"><?= html_escape($title); ?></h6>
      </div>
      <div class="d-flex align-items-center">
        <span class="text-sm me-3" style="color: #111111;"><?= html_escape($this->session->userdata('name')); ?></span>
        <a href="<?= base_url('auth/logout'); ?>" class="btn btn-sm btn-outline-dark mb-0">Logout</a>
      </div>
    </div>
  </nav>
  <div class="container-fluid py-4">
