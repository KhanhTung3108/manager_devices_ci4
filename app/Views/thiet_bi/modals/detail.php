<?php

/**
 * @var array $device
 */

?>
<?php if ($device): ?>
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Chi Tiết Thiết Bị</h5>
    </div>

    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label class="form-label">Hình ảnh thiết bị</label>

          <?php if (!empty($device['HinhAnh'])): ?>
            <div class="mt-2">
              <img
                src="<?= base_url($device['HinhAnh']) ?>"
                alt="Ảnh thiết bị"
                class="img-thumbnail d-block mx-auto"
                style="
                    max-width: 300px;
                    max-height: 250px;
                    object-fit: contain;
                ">
            </div>
          <?php else: ?>
            <div class="text-muted border rounded p-3 text-center">
              <i class="bi bi-image fs-3 d-block mb-2"></i>
              Chưa có hình ảnh thiết bị.
            </div>
          <?php endif; ?>
        </div>
        <div class="col-md-6">
          <label class="form-label">Mã Thiết Bị</label>
          <input class="form-control"
            value="<?= esc($device['MaTaiSan'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Tên Thiết Bị</label>
          <input class="form-control"
            value="<?= esc($device['TenThietBi'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Danh mục</label>
          <input class="form-control"
            value="<?= esc($device['TenDanhMuc'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Nhà cung cấp</label>
          <input class="form-control"
            value="<?= esc($device['TenNCC'] ?? 'Chưa có') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Thương hiệu</label>
          <input class="form-control"
            value="<?= esc($device['ThuongHieu'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Model</label>
          <input class="form-control"
            value="<?= esc($device['Model'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Số Serial</label>
          <input class="form-control"
            value="<?= esc($device['SoSerial'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-12">
          <label class="form-label">Mô tả</label>
          <textarea class="form-control" rows="3" readonly><?= esc($device['MoTa'] ?? '') ?></textarea>
        </div>

      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông tin mua hàng</h5>
    </div>

    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-4">
          <label class="form-label">Ngày mua</label>
          <input class="form-control"
            value="<?= esc($device['NgayMua'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-4">
          <label class="form-label">Giá mua</label>
          <input class="form-control"
            value="<?= esc($device['GiaMua'] ?? '') ?>" readonly>
        </div>

        <div class="col-md-4">
          <label class="form-label">Hạn bảo hành</label>
          <input class="form-control"
            value="<?= esc($device['HanBaoHanh'] ?? '') ?>" readonly>
        </div>

      </div>
    </div>
  </div>

<?php else: ?>
  <p class="text-danger">Không tìm thấy thiết bị!</p>
<?php endif; ?>