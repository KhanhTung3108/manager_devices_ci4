<?php
$msg = session()->getFlashdata('success')
  ?? session()->getFlashdata('error')
  ?? session()->getFlashdata('warning')
  ?? session()->getFlashdata('info');

if ($msg):
?>

  <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1100">
    <div id="liveToast" class="toast" role="alert">
      <div class="toast-header">
        <strong class="me-auto">Thông báo</strong>
        <button type="button" class="btn-close"
          data-bs-dismiss="toast"></button>
      </div>

      <div class="toast-body">
        <?= esc($msg) ?>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toastElement = document.getElementById('liveToast');

      if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
          delay: 3000
        });

        toast.show();
      }
    });
  </script>

<?php endif; ?>