<form id="handoverCapPhatForm" method="POST">

  <?= csrf_field() ?>

  <input type="hidden" name="MaPhieu" id="banGiaoMaPhieu">

  <div class="card border-0 bg-body-tertiary mb-3">
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <small class="text-muted">Mã phiếu</small>
          <div class="fw-semibold" id="banGiaoMaPhieuText">---</div>
        </div>

        <div class="col-md-6">
          <small class="text-muted">Nhân viên nhận</small>
          <div class="fw-semibold" id="banGiaoNhanVien">---</div>
        </div>
        <div class="col-md-6">
          <small class="text-muted">Người cấp phát</small>
          <div class="fw-semibold" id="banGiaoNguoiCapPhat">---</div>
        </div>
        <div class="col-md-6">
          <small class="text-muted">Số lượng thiết bị</small>
          <div class="fw-semibold" id="banGiaoSoLuong">---</div>
        </div>

        <div class="col-md-6">
          <small class="text-muted">Ngày bàn giao</small>
          <div class="fw-semibold" id="banGiaoNgay">Chưa bàn giao</div>
        </div>

        <div class="col-6">
          <small class="text-muted">Ghi chú</small>
          <div id="banGiaoGhiChu">---</div>
        </div>

      </div>
    </div>
  </div>

  <div class="alert alert-warning mb-0">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Sau khi xác nhận, phiếu sẽ chuyển sang
    <strong>Đang sử dụng</strong> và thiết bị được ghi nhận đã bàn giao.
  </div>

</form>