<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
$warning = session()->getFlashdata('warning');
$info    = session()->getFlashdata('info');

$msg = $success ?: ($error ?: ($warning ?: $info));
?>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 11000;">
  <div id="liveToast"
    class="toast"
    role="alert"
    aria-live="assertive"
    aria-atomic="true">

    <div class="toast-header">
      <strong class="me-auto">Thông báo</strong>

      <button type="button"
        class="btn-close"
        data-bs-dismiss="toast"
        aria-label="Đóng">
      </button>
    </div>

    <div class="toast-body">
      <?= esc($msg ?? '') ?>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const toastElement = document.getElementById('liveToast');
    const message = <?= json_encode($msg) ?>;

    if (!toastElement) return;

    // Không có nội dung thì ẩn Toast
    if (!message || !String(message).trim()) {
      toastElement.classList.remove('show', 'showing');
      toastElement.style.display = 'none';
      return;
    }

    toastElement.style.display = '';

    // Hiển thị Toast khi có Flashdata
    if (window.bootstrap?.Toast) {
      bootstrap.Toast.getOrCreateInstance(toastElement, {
        delay: 3000,
        autohide: true
      }).show();
    }
  });

  // Hàm dùng chung cho AJAX
  window.showToast = function(message, type = 'success') {
    const toastElement = document.getElementById('liveToast');

    if (!toastElement || !message || !String(message).trim()) {
      return;
    }

    if (!window.bootstrap?.Toast) {
      console.error('Bootstrap Toast chưa được tải.');
      return;
    }

    const toastBody = toastElement.querySelector('.toast-body');

    toastBody.textContent = message;
    toastElement.style.display = '';

    bootstrap.Toast.getOrCreateInstance(toastElement, {
      delay: 3000,
      autohide: true
    }).show();
  };
</script>