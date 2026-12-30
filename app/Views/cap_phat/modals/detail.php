<div class="container-fluid">

  <!-- Thông tin phiếu cấp phát -->
  <div class="card card-primary card-outline">
    <div class="card-header">
      <h5 class="card-title mb-0">
        <i class="bi bi-file-earmark-text me-1"></i>
        Thông tin phiếu cấp phát
      </h5>
    </div>

    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-4">
          <label class="form-label text-muted">Mã phiếu</label>
          <div class="fw-semibold" id="detailMaPhieu">---</div>
        </div>

        <div class="col-md-4">
          <label class="form-label text-muted">Ngày cấp phát</label>
          <div class="fw-semibold" id="detailNgayCapPhat">---</div>
        </div>

        <div class="col-md-4">
          <label class="form-label text-muted">Trạng thái phiếu</label>
          <div id="detailTrangThai">---</div>
        </div>

        <div class="col-md-6">
          <label class="form-label text-muted">Nhân viên nhận</label>
          <div class="fw-semibold" id="detailNhanVien">---</div>
        </div>

        <div class="col-md-6">
          <label class="form-label text-muted">Người cấp phát</label>
          <div class="fw-semibold" id="detailNguoiCapPhat">---</div>
        </div>

        <div class="col-12">
          <label class="form-label text-muted">Ghi chú</label>
          <div class="border rounded p-2 bg-light"
            id="detailGhiChu">
            Chưa có ghi chú
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Danh sách thiết bị -->
  <div class="card card-primary card-outline mt-3">

    <div class="card-header">
      <h5 class="card-title mb-0">
        <i class="bi bi-pc-display me-1"></i>
        Danh sách thiết bị
      </h5>
    </div>

    <div class="card-body">

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

          <thead class="table-light">
            <tr>
              <th class="text-center">STT</th>
              <th>Mã tài sản</th>
              <th>Tên thiết bị</th>
              <th>Thương hiệu</th>
              <th>Model</th>
              <th>Số Serial</th>
              <th>Tình trạng cấp</th>
              <th>Trạng thái</th>
            </tr>
          </thead>

          <tbody id="detailDeviceTableBody">
            <tr>
              <td colspan="8"
                class="text-center text-muted py-4">
                Chưa có dữ liệu
              </td>
            </tr>
          </tbody>

        </table>
      </div>

    </div>
  </div>

  <!-- Thông tin thu hồi -->
  <div class="card card-primary card-outline mt-3">

    <div class="card-header">
      <h5 class="card-title mb-0">
        <i class="bi bi-arrow-return-left me-1"></i>
        Thông tin thu hồi thiết bị
      </h5>
    </div>

    <div class="card-body">

      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">

          <thead class="table-light">
            <tr>
              <th class="text-center">STT</th>
              <th>Mã tài sản</th>
              <th>Ngày thu hồi</th>
              <th>Tình trạng thu hồi</th>
              <th>Ghi chú thu hồi</th>
            </tr>
          </thead>

          <tbody id="detailReturnTableBody">
            <tr>
              <td colspan="5"
                class="text-center text-muted py-4">
                Chưa có thông tin thu hồi
              </td>
            </tr>
          </tbody>

        </table>
      </div>

    </div>
  </div>

</div>