<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Nusantara Digital</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/minimal-mono.css'); ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card">
          <div class="card-header pb-0 pt-4 text-center border-0">
            <div class="mb-2">
              <img src="<?= base_url('assets/img/logo.svg'); ?>" alt="Nusantara Digital" style="height:30px;width:auto;">
            </div>
            <p class="text-xs text-uppercase font-weight-bolder mb-1" style="color: #6b7280; letter-spacing: 0.08em;">Nusantara Digital</p>
            <h4 class="font-weight-bolder mb-1" style="color: #111111;">Login</h4>
            <p class="text-sm text-secondary mb-0">Masuk dengan akun Anda</p>
          </div>
          <div class="card-body">
            <?php if ($this->session->flashdata('error')): ?>
              <div class="alert alert-danger text-white text-sm"><?= $this->session->flashdata('error'); ?></div>
            <?php endif; ?>
            <?= validation_errors('<div class="alert alert-danger text-white text-sm">', '</div>'); ?>
            <form method="post" action="<?= base_url('auth'); ?>">
              <div class="mb-3">
                <label class="form-control-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-control-label">Password</label>
                <input type="password" name="password" class="form-control" required>
              </div>
              <button type="submit" class="btn btn-dark w-100 mb-0">Masuk</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/argon-dashboard.min.js'); ?>"></script>
</body>
</html>
