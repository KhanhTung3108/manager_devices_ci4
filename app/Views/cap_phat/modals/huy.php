<form id="cancelCapPhatForm">
  <?= csrf_field() ?>
  <div class="modal-body">

    <input type="hidden" id="cancelMaPhieu" name="MaPhieu">

    <div class="text-center mb-3">
      <i class="bi bi-exclamation-triangle text-warning"
        style="font-size: 3rem;"></i>
    </div>

    <p class="text-center mb-2">
      Bạn có chắc chắn muốn hủy phiếu cấp phát
      <strong id="cancelMaPhieuText"></strong>?
    </p>

    <div class="alert alert-warning mb-0">
      <i class="bi bi-info-circle me-1"></i>
      Các thiết bị trong phiếu sẽ được chuyển về trạng thái có sẵn.
    </div>

  </div>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary"
      data-bs-dismiss="modal">
      Đóng
    </button>

    <button type="submit" class="btn btn-danger" id="btnSubmitCancel">
      <i class="bi bi-x-circle me-1"></i>
      Xác nhận hủy
    </button>
  </div>
</form>