    </div>
  </main>
  <script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/plugins/smooth-scrollbar.min.js'); ?>"></script>
  <script src="<?= base_url('assets/js/argon-dashboard.min.js'); ?>"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.modal').forEach(function (modalEl) {
        if (modalEl.parentElement !== document.body) {
          document.body.appendChild(modalEl);
        }
      });

      <?php if ($this->session->flashdata('success')): ?>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Berhasil',
          text: <?= json_encode($this->session->flashdata('success')); ?>,
          timer: 2500,
          showConfirmButton: false
        });
      }
      <?php endif; ?>

      <?php if ($this->session->flashdata('error')): ?>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'error',
          title: 'Gagal',
          text: <?= json_encode($this->session->flashdata('error')); ?>
        });
      }
      <?php endif; ?>

      document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          var href = this.getAttribute('href');
          var msg  = this.getAttribute('data-confirm') || 'Data yang dihapus tidak dapat dikembalikan.';
          if (typeof Swal !== 'undefined') {
            e.preventDefault();
            Swal.fire({
              title: 'Konfirmasi Hapus',
              text: msg,
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#111111',
              cancelButtonColor: '#71717a',
              confirmButtonText: 'Ya, Hapus!',
              cancelButtonText: 'Batal'
            }).then(function (result) {
              if (result.isConfirmed) {
                window.location.href = href;
              }
            });
          }
        });
      });
    });
  </script>
</body>
</html>
