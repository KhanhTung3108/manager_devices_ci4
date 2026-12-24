<?php

/**
 * @var array $errors
 * @var array $devices
 * @var array $technicians
 * @var array $employees
 * @var int|null $currentMaTK
 * @var array|null $currentEmployee
 */

$errors = session()->getFlashdata('errors') ?? [];

$isAdmin = session()->get('Role') === 'admin';
$currentMaTK = $currentMaTK ?? session()->get('MaTK');
$currentEmployee = $currentEmployee ?? null;

?>

<form action="<?= base_url('bao-tri/store') ?>" method="POST" id="createMaintenanceForm">
  <?= csrf_field() ?>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="MaTB" class="form-label">Thiết bị <span class="text-danger">*</span></label>
          <select class="form-select <?= isset($errors['MaTB']) ? 'is-invalid' : '' ?>" id="MaTB" name="MaTB">
            <option value="">-- Chọn thiết bị --</option>
            <?php foreach ($devices as $device): ?>
              <option value="<?= esc($device['MaTB']) ?>"
                <?= old('MaTB') == $device['MaTB'] ? 'selected' : '' ?>>
                <?= esc($device['MaTaiSan'] . ' - ' . $device['TenThietBi']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <?php if (isset($errors['MaTB'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['MaTB']) ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Bảo Trì</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <label for="LoaiBaoTri" class="form-label">Loại bảo trì <span class="text-danger">*</span></label>
          <select class="form-select <?= isset($errors['LoaiBaoTri']) ? 'is-invalid' : '' ?>" id="LoaiBaoTri" name="LoaiBaoTri">
            <option value="">-- Chọn loại bảo trì --</option>
            <option value="sua_chua" <?= old('LoaiBaoTri') == 'sua_chua' ? 'selected' : '' ?>>Sửa chữa</option>
            <option value="bao_duong" <?= old('LoaiBaoTri') == 'bao_duong' ? 'selected' : '' ?>>Bảo dưỡng</option>
          </select>
          <?php if (isset($errors['LoaiBaoTri'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['LoaiBaoTri']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="NgayBaoTri" class="form-label">Ngày bảo trì <span class="text-danger">*</span></label>
          <input type="date" class="form-control <?= isset($errors['NgayBaoTri']) ? 'is-invalid' : '' ?>"
            id="NgayBaoTri" name="NgayBaoTri"
            value="<?= esc(old('NgayBaoTri') ?? date('Y-m-d')) ?>">
          <?php if (isset($errors['NgayBaoTri'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['NgayBaoTri']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-12">
          <label for="NoiDung" class="form-label">Nội dung bảo trì <span class="text-danger">*</span></label>
          <textarea class="form-control <?= isset($errors['NoiDung']) ? 'is-invalid' : '' ?>"
            id="NoiDung" name="NoiDung" rows="3"
            placeholder="Nhập nội dung bảo trì"><?= esc(old('NoiDung') ?? '') ?></textarea>
          <?php if (isset($errors['NoiDung'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['NoiDung']) ?></div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Người Báo Hỏng</h5>
    </div>

    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="NguoiBaoHong" class="form-label">
            Người báo hỏng <span class="text-danger">*</span>
          </label>

          <?php if ($isAdmin): ?>
            <select
              class="form-select <?= isset($errors['NguoiBaoHong']) ? 'is-invalid' : '' ?>"
              id="NguoiBaoHong"
              name="NguoiBaoHong">

              <option value="">-- Chọn người báo hỏng --</option>

              <?php foreach ($employees as $employee): ?>
                <option
                  value="<?= esc($employee['MaTK']) ?>"
                  <?= old('NguoiBaoHong') == $employee['MaTK'] ? 'selected' : '' ?>>
                  <?= esc($employee['HoTen']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <input
              type="text"
              class="form-control"
              value="<?= esc($currentEmployee['HoTen'] ?? 'Không tìm thấy thông tin nhân viên') ?>"
              readonly>

            <input
              type="hidden"
              name="NguoiBaoHong"
              value="<?= esc($currentMaTK ?? '') ?>">
          <?php endif; ?>

          <?php if (isset($errors['NguoiBaoHong'])): ?>
            <div class="text-danger small mt-1">
              <?= esc($errors['NguoiBaoHong']) ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>