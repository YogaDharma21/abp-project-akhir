<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - SINKRO Manajemen Proyek | PT Nusantara Digital</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
</head>
<body class="bg-gray-100 d-flex align-items-center vh-100">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-4">
        <div class="card shadow-sm">
          <div class="card-header pb-0 text-center">
            <p class="text-xs text-uppercase text-primary font-weight-bolder mb-1">PT Nusantara Digital</p>
            <h4 class="font-weight-bolder mb-1">SINKRO Manajemen Proyek</h4>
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
              <button type="submit" class="btn bg-gradient-primary w-100 mb-0">Masuk</button>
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
