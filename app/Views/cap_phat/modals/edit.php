<?php

/**
 * @var array $nhanVien
 */
?>

<form id="editCapPhatForm"
  method="POST">

  <?= csrf_field() ?>

  <input type="hidden" name="MaPhieu" id="editMaPhieu">

  <div class="row g-3">

    <!-- Nhân viên nhận -->
    <div class="col-md-6">
      <label for="editMaNV" class="form-label">
        Nhân viên nhận <span class="text-danger">*</span>
      </label>

      <select name="MaNV" id="editMaNV" class="form-select">
        <option value="">-- Chọn nhân viên --</option>

        <?php foreach ($nhanVien as $nv): ?>
          <option value="<?= esc($nv['MaNV']) ?>">
            <?= esc($nv['HoTen']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="invalid-feedback" id="editError-MaNV"></div>
    </div>

    <!-- Tình trạng cấp phát -->
    <div class="col-md-6">
      <label for="editTinhTrangCap" class="form-label">
        Tình trạng cấp phát <span class="text-danger">*</span>
      </label>

      <input type="text"
        name="TinhTrangCap"
        id="editTinhTrangCap"
        class="form-control"
        maxlength="100"
        placeholder="Ví dụ: Thiết bị hoạt động tốt">

      <div class="invalid-feedback" id="editError-TinhTrangCap"></div>
    </div>

    <!-- Danh sách thiết bị -->
    <div class="col-12">
      <label class="form-label">
        Danh sách thiết bị <span class="text-danger">*</span>
      </label>

      <div class="border rounded p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="fw-semibold">Danh sách thiết bị khả dụng</span>

          <span class="badge text-bg-primary" id="editSelectedDeviceCount">
            Đã chọn: 0
          </span>
        </div>

        <div class="table-responsive"
          style="max-height: 250px; overflow-y: auto;">

          <table class="table table-hover table-sm align-middle mb-0">

            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 50px;">
                  Chọn
                </th>
                <th>Mã thiết bị</th>
                <th>Tên thiết bị</th>
                <th>Thương hiệu</th>
              </tr>
            </thead>

            <tbody id="editDeviceTableBody">
              <tr>
                <td colspan="4" class="text-center text-muted">
                  Đang tải dữ liệu...
                </td>
              </tr>
            </tbody>

          </table>
        </div>

        <div class="invalid-feedback" id="editError-MaTB"></div>

      </div>
    </div>

    <!-- Ghi chú -->
    <div class="col-12">
      <label for="editGhiChu" class="form-label">
        Ghi chú
      </label>

      <textarea name="GhiChu"
        id="editGhiChu"
        class="form-control"
        rows="3"
        maxlength="1000"
        placeholder="Nhập ghi chú nếu có..."></textarea>

      <div class="invalid-feedback" id="editError-GhiChu"></div>
    </div>

  </div>
</form>