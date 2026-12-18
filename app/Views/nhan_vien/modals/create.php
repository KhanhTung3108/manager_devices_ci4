<?php
/**
 * @var array $errors
 *
 */
$errors = session()->getFlashdata('errors') ?? [];
?>
<form action="<?= base_url('nhan-vien/store') ?>" method="POST" id="createEmployeesForm">
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Nhân Viên</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="MaNhanSu" class="form-label">Mã Nhân Sự <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['MaNhanSu']) ? 'is-invalid' : '' ?>" id="MaNhanSu"
            value="<?= esc(old('MaNhanSu') ?? '') ?>"
            name="MaNhanSu" placeholder="Nhập mã nhân sự vd: NS001">
          <?php if (isset($errors['MaNhanSu'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaNhanSu'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="HoTen" class="form-label">Họ Tên <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['HoTen']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('HoTen') ?? '') ?>"
            id="HoTen" name="HoTen" placeholder="Nhập họ tên nhân viên">
          <?php if (isset($errors['HoTen'])): ?>
            <div class="text-danger small mt-1"><?= $errors['HoTen'] ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Công Việc Và Liên Hệ</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-4">
          <label for="Email" class="form-label">Email<span class="text-danger">*</span></label>
          <input type="email" class="form-control <?= isset($errors['Email']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('Email') ?? '') ?>"
            id="Email" name="Email" placeholder="Nhập email">
          <?php if (isset($errors['Email'])): ?>
            <div class="text-danger small mt-1"><?= $errors['Email'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="SDT" class="form-label">Số điện thoại<span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['SDT']) ? 'is-invalid' : '' ?>"
            value="<?= esc(old('SDT') ?? '') ?>"
            id="SDT" name="SDT" placeholder="Nhập số điện thoại">
          <?php if (isset($errors['SDT'])): ?>
            <div class="text-danger small mt-1"><?= $errors['SDT'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="ChucVu" class="form-label">Chức vụ</label>
          <select class="form-select <?= isset($errors['ChucVu']) ? 'is-invalid' : '' ?>" id="ChucVu" name="ChucVu">
            <option value="">-- Chọn chức vụ --</option>
            <option value="Giám đốc" <?= (old('ChucVu') ?? '') == 'Giám đốc' ? 'selected' : '' ?>>Giám đốc</option>
            <option value="Phó giám đốc" <?= (old('ChucVu') ?? '') == 'Phó giám đốc' ? 'selected' : '' ?>>Phó giám đốc</option>
            <option value="Trưởng phòng" <?= (old('ChucVu') ?? '') == 'Trưởng phòng' ? 'selected' : '' ?>>Trưởng phòng</option>
            <option value="Phó phòng" <?= (old('ChucVu') ?? '') == 'Phó phòng' ? 'selected' : '' ?>>Phó phòng</option>
            <option value="Nhân viên IT" <?= (old('ChucVu') ?? '') == 'Nhân viên IT' ? 'selected' : '' ?>>Nhân viên IT</option>
            <option value="Nhân viên kế toán" <?= (old('ChucVu') ?? '') == 'Nhân viên kế toán' ? 'selected' : '' ?>>Nhân viên kế toán</option>
            <option value="Nhân viên Marketing" <?= (old('ChucVu') ?? '') == 'Nhân viên Marketing' ? 'selected' : '' ?>>Nhân viên Marketing</option>
            <option value="Kỹ thuật viên" <?= (old('ChucVu') ?? '') == 'Kỹ thuật viên' ? 'selected' : '' ?>>Kỹ thuật viên</option>
          </select>
          <?php if (isset($errors['ChucVu'])): ?>
            <div class="text-danger small mt-1"><?= $errors['ChucVu'] ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</form>