
<form action="<?= base_url('xu-ly-bao-tri/hoan-thanh') ?>" method="POST" id="completeMaintenanceForm">
  <?= csrf_field() ?>

  <input type="hidden" name="MaBaoTri" id="completeMaBaoTri"
    value="<?= esc(old('MaBaoTri') ?? '') ?>">

  <div class="mb-3">
    <label for="completeNgayHoanThanh" class="form-label">
      Ngày hoàn thành <span class="text-danger">*</span>
    </label>

    <input
      type="date"
      class="form-control <?= isset($errors['NgayHoanThanh']) ? 'is-invalid' : '' ?>"
      id="completeNgayHoanThanh"
      name="NgayHoanThanh"
      value="<?= esc(old('NgayHoanThanh') ?? date('Y-m-d')) ?>">

    <?php if (isset($errors['NgayHoanThanh'])): ?>
      <div class="text-danger small mt-1">
        <?= esc($errors['NgayHoanThanh']) ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="completeKetQua" class="form-label">Kết quả bảo trì</label>

    <textarea
      class="form-control <?= isset($errors['KetQua']) ? 'is-invalid' : '' ?>"
      id="completeKetQua"
      name="KetQua"
      rows="3"
      placeholder="Nhập kết quả xử lý"><?= esc(old('KetQua') ?? '') ?></textarea>

    <?php if (isset($errors['KetQua'])): ?>
      <div class="text-danger small mt-1">
        <?= esc($errors['KetQua']) ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="mb-3">
    <label for="completeChiPhi" class="form-label">Chi phí (VNĐ)</label>

    <input
      type="number"
      class="form-control <?= isset($errors['ChiPhi']) ? 'is-invalid' : '' ?>"
      id="completeChiPhi"
      name="ChiPhi"
      min="0"
      value="<?= esc(old('ChiPhi') ?? '') ?>"
      placeholder="Nhập chi phí">

    <?php if (isset($errors['ChiPhi'])): ?>
      <div class="text-danger small mt-1">
        <?= esc($errors['ChiPhi']) ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="modal-footer px-0 pb-0">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
      Đóng
    </button>

    <button type="submit" class="btn btn-success">
      <i class="bi bi-check-circle me-1"></i>
      Xác nhận hoàn thành
    </button>
  </div>
</form>