<?php

/**
 * @var array $deviceEdit
 * @var array $danhMuc
 * @var array $nhaCungCap
 */
?>
<?php if (!empty($deviceEdit)): ?>
  <?php
  $errors = session()->getFlashdata('errors') ?? [];

  $trangThai = [
    'co_san' => 'Có sẵn',
    'hong' => 'Hỏng',
    'da_thanh_ly' => 'Đã thanh lý',
  ];

  // Ưu tiên dữ liệu người dùng vừa nhập, nếu không có thì lấy dữ liệu thiết bị
  $getValue = function ($field) use ($deviceEdit) {
    return old($field, $deviceEdit[$field] ?? '');
  };

  // Kiểm tra thiết bị đang bảo trì
  $isMaintenance = $getValue('TrangThai') === 'bao_tri';
  ?>

  <form action="<?= base_url('thiet-bi/update/' . $deviceEdit['MaTB']) ?>"
    method="POST"
    id="editDeviceForm">

    <?= csrf_field() ?>

    <input type="hidden" name="MaTB" value="<?= esc($deviceEdit['MaTB']) ?>">

    <!-- THÔNG TIN THIẾT BỊ -->
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">

          <!-- Mã tài sản -->
          <div class="col-md-6">
            <label for="editMaTaiSan" class="form-label">
              Mã Thiết Bị <span class="text-danger">*</span>
            </label>

            <input type="text"
              class="form-control <?= isset($errors['MaTaiSan']) ? 'is-invalid' : '' ?>"
              id="editMaTaiSan"
              name="MaTaiSan"
              value="<?= esc($getValue('MaTaiSan')) ?>"
              placeholder="Nhập mã thiết bị" readonly>

            <?php if (isset($errors['MaTaiSan'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['MaTaiSan']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Tên thiết bị -->
          <div class="col-md-6">
            <label for="editTenThietBi" class="form-label">
              Tên Thiết Bị <span class="text-danger">*</span>
            </label>

            <input type="text"
              class="form-control <?= isset($errors['TenThietBi']) ? 'is-invalid' : '' ?>"
              id="editTenThietBi"
              name="TenThietBi"
              value="<?= esc($getValue('TenThietBi')) ?>"
              placeholder="Nhập tên thiết bị">

            <?php if (isset($errors['TenThietBi'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['TenThietBi']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Danh mục -->
          <div class="col-md-6">
            <label for="editMaDanhMuc" class="form-label">
              Danh Mục <span class="text-danger">*</span>
            </label>

            <select
              class="form-select <?= isset($errors['MaDanhMuc']) ? 'is-invalid' : '' ?>"
              id="editMaDanhMuc"
              name="MaDanhMuc">

              <option value="">-- Chọn danh mục --</option>

              <?php foreach ($danhMuc as $item): ?>
                <option value="<?= esc($item['MaDanhMuc']) ?>"
                  <?= $getValue('MaDanhMuc') == $item['MaDanhMuc'] ? 'selected' : '' ?>>
                  <?= esc($item['TenDanhMuc']) ?>
                </option>
              <?php endforeach; ?>

            </select>

            <?php if (isset($errors['MaDanhMuc'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['MaDanhMuc']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Nhà cung cấp -->
          <div class="col-md-6">
            <label for="editMaNCC" class="form-label">
              Nhà Cung Cấp
            </label>

            <select
              class="form-select <?= isset($errors['MaNCC']) ? 'is-invalid' : '' ?>"
              id="editMaNCC"
              name="MaNCC">

              <option value="">-- Chọn nhà cung cấp --</option>

              <?php foreach ($nhaCungCap as $item): ?>
                <option value="<?= esc($item['MaNCC']) ?>"
                  <?= $getValue('MaNCC') == $item['MaNCC'] ? 'selected' : '' ?>>
                  <?= esc($item['TenNCC']) ?>
                </option>
              <?php endforeach; ?>

            </select>

            <?php if (isset($errors['MaNCC'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['MaNCC']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Thương hiệu -->
          <div class="col-md-6">
            <label for="editThuongHieu" class="form-label">
              Thương Hiệu
            </label>

            <input type="text"
              class="form-control <?= isset($errors['ThuongHieu']) ? 'is-invalid' : '' ?>"
              id="editThuongHieu"
              name="ThuongHieu"
              value="<?= esc($getValue('ThuongHieu')) ?>"
              placeholder="VD: Dell, HP, Logitech">

            <?php if (isset($errors['ThuongHieu'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['ThuongHieu']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Model -->
          <div class="col-md-6">
            <label for="editModel" class="form-label">
              Model
            </label>

            <input type="text"
              class="form-control <?= isset($errors['Model']) ? 'is-invalid' : '' ?>"
              id="editModel"
              name="Model"
              value="<?= esc($getValue('Model')) ?>"
              placeholder="Nhập model thiết bị">

            <?php if (isset($errors['Model'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['Model']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Serial -->
          <div class="col-md-6">
            <label for="editSoSerial" class="form-label">
              Số Serial
            </label>

            <input type="text"
              class="form-control <?= isset($errors['SoSerial']) ? 'is-invalid' : '' ?>"
              id="editSoSerial"
              name="SoSerial"
              value="<?= esc($getValue('SoSerial')) ?>"
              placeholder="Nhập số Serial">

            <?php if (isset($errors['SoSerial'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['SoSerial']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Trạng thái -->
          <div class="col-md-6">
            <label for="editTrangThai" class="form-label">
              Trạng Thái <span class="text-danger">*</span>
            </label>

            <select
              class="form-select <?= isset($errors['TrangThai']) ? 'is-invalid' : '' ?>"
              id="editTrangThai"
              name="TrangThai"
              <?= $isMaintenance ? 'disabled' : '' ?>>

              <?php foreach ($trangThai as $key => $value): ?>
                <option value="<?= esc($key) ?>"
                  <?= $getValue('TrangThai') === $key ? 'selected' : '' ?>>
                  <?= esc($value) ?>
                </option>
              <?php endforeach; ?>

            </select>

            <?php if ($isMaintenance): ?>
              <input type="hidden" name="TrangThai" value="bao_tri">

              <small class="text-muted">
                Trạng thái này được quản lý thông qua phiếu bảo trì.
              </small>
            <?php endif; ?>

            <?php if (isset($errors['TrangThai'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['TrangThai']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Mô tả -->
          <div class="col-md-12">
            <label for="editMoTa" class="form-label">
              Mô Tả
            </label>

            <textarea
              class="form-control <?= isset($errors['MoTa']) ? 'is-invalid' : '' ?>"
              id="editMoTa"
              name="MoTa"
              rows="4"
              placeholder="Nhập mô tả thiết bị..."><?= esc($getValue('MoTa')) ?></textarea>

            <?php if (isset($errors['MoTa'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['MoTa']) ?>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

    <!-- THÔNG TIN MUA HÀNG -->
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Mua Hàng</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">

          <!-- Ngày mua -->
          <div class="col-md-4">
            <label for="editNgayMua" class="form-label">
              Ngày Mua
            </label>

            <input type="date"
              class="form-control <?= isset($errors['NgayMua']) ? 'is-invalid' : '' ?>"
              id="editNgayMua"
              name="NgayMua"
              value="<?= esc($getValue('NgayMua')) ?>">

            <?php if (isset($errors['NgayMua'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['NgayMua']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Giá mua -->
          <div class="col-md-4">
            <label for="editGiaMua" class="form-label">
              Giá Mua (VNĐ)
            </label>

            <input type="number"
              min="0"
              class="form-control <?= isset($errors['GiaMua']) ? 'is-invalid' : '' ?>"
              id="editGiaMua"
              name="GiaMua"
              value="<?= esc($getValue('GiaMua')) ?>"
              placeholder="Nhập giá mua">

            <?php if (isset($errors['GiaMua'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['GiaMua']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Hạn bảo hành -->
          <div class="col-md-4">
            <label for="editHanBaoHanh" class="form-label">
              Hạn Bảo Hành
            </label>

            <input type="date"
              class="form-control <?= isset($errors['HanBaoHanh']) ? 'is-invalid' : '' ?>"
              id="editHanBaoHanh"
              name="HanBaoHanh"
              value="<?= esc($getValue('HanBaoHanh')) ?>">

            <?php if (isset($errors['HanBaoHanh'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['HanBaoHanh']) ?>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

  </form>
<?php endif; ?>