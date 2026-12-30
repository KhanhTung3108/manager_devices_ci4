<form id="thuHoiForm">
  <?= csrf_field() ?>
  <div class="modal-body">

    <!-- Danh sách thiết bị -->
    <div class="mb-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <label class="form-label fw-semibold mb-0">
          Danh sách thiết bị cần thu hồi
          <span class="text-danger">*</span>
        </label>

        <span class="badge bg-primary">
          Đã chọn: <span id="soLuongThuHoi">0</span>
        </span>
      </div>

      <div class="table-responsive border rounded">
        <table class="table table-hover table-bordered align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="text-center" width="45">
                <input type="checkbox"
                  class="form-check-input"
                  id="checkAllThuHoi"
                  title="Chọn tất cả thiết bị">
              </th>
              <th>Mã tài sản</th>
              <th>Tên thiết bị</th>
              <th width="130">Kết quả thu hồi</th>
              <th width="180">Tình trạng</th>
              <th width="180">Ghi chú</th>
            </tr>
          </thead>

          <tbody id="danhSachThietBiThuHoi">
            <tr>
              <td colspan="6" class="text-center text-muted py-3">
                Chưa có dữ liệu thiết bị.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <small class="text-muted mt-2 d-block">
        Chỉ thiết bị đang sử dụng mới được phép chọn thu hồi.
        Mỗi thiết bị có kết quả thu hồi riêng.
      </small>
    </div>

    <!-- Thống kê -->
    <div class="row g-2 mb-3">
      <div class="col-md-6">
        <div class="border rounded p-2 text-center">
          <div class="text-muted small">Đã thu hồi</div>
          <div class="fw-bold text-success" id="soLuongDaThuHoi">
            0
          </div>
        </div>
      </div>

      <div class="col-md-6">
        <div class="border rounded p-2 text-center">
          <div class="text-muted small">Bị mất</div>
          <div class="fw-bold text-danger" id="soLuongBiMat">
            0
          </div>
        </div>
      </div>
    </div>

    <!-- Cảnh báo -->
    <div class="alert alert-warning mb-0">
      <i class="bi bi-exclamation-triangle me-2"></i>
      Thiết bị được đánh dấu bị mất sẽ chuyển sang trạng thái mất
      và không được đưa về danh sách thiết bị có sẵn.
    </div>

  </div>

  <!-- Footer -->
  <div class="modal-footer">
    <button type="button"
      class="btn btn-secondary"
      data-bs-dismiss="modal">
      Đóng
    </button>

    <button type="submit"
      class="btn btn-primary"
      id="btnSubmitThuHoi">
      <i class="bi bi-arrow-return-left me-1"></i>
      Xác nhận thu hồi
    </button>
  </div>
</form>