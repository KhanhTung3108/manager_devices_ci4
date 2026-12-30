<?php

/**
 * @var array $nhanVien
 * @var array $thietBi
 */
?>

<form id="createCapPhatForm"
  action="<?= site_url('cap-phat/store') ?>"
  method="POST">

  <?= csrf_field() ?>

  <div class="row g-3">

    <!-- Nhân viên nhận -->
    <div class="col-md-6">
      <label for="createMaNV" class="form-label">
        Nhân viên nhận <span class="text-danger">*</span>
      </label>

      <select name="MaNV" id="createMaNV" class="form-select">
        <option value="">-- Chọn nhân viên --</option>

        <?php foreach ($nhanVien as $nv): ?>
          <option value="<?= esc($nv['MaNV']) ?>">
            <?= esc($nv['HoTen']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <div class="invalid-feedback" id="error-MaNV"></div>
    </div>

    <!-- Tình trạng cấp phát -->
    <div class="col-md-6">
      <label for="createTinhTrangCap" class="form-label">
        Tình trạng cấp phát <span class="text-danger">*</span>
      </label>

      <input type="text"
        name="TinhTrangCap"
        id="createTinhTrangCap"
        class="form-control"
        maxlength="100"
        placeholder="Ví dụ: Thiết bị hoạt động tốt">

      <div class="invalid-feedback" id="error-TinhTrangCap"></div>
    </div>

    <!-- Danh sách thiết bị -->
    <div class="col-12">
      <label class="form-label">
        Danh sách thiết bị <span class="text-danger">*</span>
      </label>

      <div class="border rounded p-3">

        <div class="d-flex justify-content-between align-items-center mb-3">
          <span class="fw-semibold">Thiết bị có sẵn</span>

          <span class="badge text-bg-primary" id="selectedDeviceCount">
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

            <tbody>
              <?php if (!empty($thietBi)): ?>

                <?php foreach ($thietBi as $tb): ?>
                  <tr>
                    <td class="text-center">
                      <input type="checkbox"
                        class="form-check-input device-checkbox"
                        name="MaTB[]"
                        value="<?= esc($tb['MaTB']) ?>">
                    </td>

                    <td><?= esc($tb['MaTaiSan']) ?></td>

                    <td><?= esc($tb['TenThietBi']) ?></td>

                    <td><?= esc($tb['ThuongHieu'] ?? '—') ?></td>
                  </tr>
                <?php endforeach; ?>

              <?php else: ?>

                <tr>
                  <td colspan="4" class="text-center text-muted py-3">
                    Không có thiết bị khả dụng.
                  </td>
                </tr>

              <?php endif; ?>
            </tbody>

          </table>
        </div>

        <!-- Lỗi danh sách thiết bị -->
        <div class="invalid-feedback" id="error-MaTB"></div>

      </div>
    </div>

    <!-- Ghi chú -->
    <div class="col-12">
      <label for="createGhiChu" class="form-label">
        Ghi chú
      </label>

      <textarea name="GhiChu"
        id="createGhiChu"
        class="form-control"
        rows="3"
        maxlength="1000"
        placeholder="Nhập ghi chú nếu có..."></textarea>

      <div class="invalid-feedback" id="error-GhiChu"></div>
    </div>

  </div>
</form>