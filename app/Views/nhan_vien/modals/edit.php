<?php

/**
 * @var array $errors
 *@var array $employeesEdit
 */
if (!empty($employeesEdit)):
  $errors = session()->getFlashdata('errors') ?? [];

  // Ưu tiên dữ liệu người dùng vừa nhập
  $getValue = function ($field) use ($employeesEdit) {
    return old($field, $employeesEdit[$field] ?? '');
  };
?>
<form action="<?= base_url('nhan-vien/update/' .$employeesEdit['MaNV']) ?>" method="POST" id="editEmployeesForm">
  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Sửa Nhân Viên</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <input type="hidden" name="MaNV"
            value="<?= esc($getValue('MaNV')) ?>">
          
            <label for="MaNhanSu" class="form-label">Mã Nhân Sự <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['MaNhanSu']) ? 'is-invalid' : '' ?>" id="MaNhanSu"
            value="<?= esc($getValue('MaNhanSu') ?? '') ?>"
            name="MaNhanSu" placeholder="Nhập mã nhân sự" readonly> 
          <?php if (isset($errors['MaNhanSu'])): ?>
            <div class="text-danger small mt-1"><?= $errors['MaNhanSu'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-6">
          <label for="HoTen" class="form-label">Họ Tên <span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['HoTen']) ? 'is-invalid' : '' ?>"
            value="<?= esc($getValue('HoTen') ?? '') ?>"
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
            value="<?= esc($getValue('Email') ?? '') ?>"
            id="Email" name="Email" placeholder="Nhập email">
          <?php if (isset($errors['Email'])): ?>
            <div class="text-danger small mt-1"><?= $errors['Email'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="SDT" class="form-label">Số điện thoại<span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['SDT']) ? 'is-invalid' : '' ?>"
            value="<?= esc($getValue('SDT') ?? '') ?>"
            id="SDT" name="SDT" placeholder="Nhập số điện thoại">
          <?php if (isset($errors['SDT'])): ?>
            <div class="text-danger small mt-1"><?= $errors['SDT'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="ChucVu" class="form-label">Chức vụ</label>
          <select class="form-select <?= isset($errors['ChucVu']) ? 'is-invalid' : '' ?>" id="ChucVu" name="ChucVu">
            <option value="">-- Chọn chức vụ --</option>
            <option value="Giám đốc" <?= ($getValue('ChucVu') ?? '') == 'Giám đốc' ? 'selected' : '' ?>>Giám đốc</option>
            <option value="Phó giám đốc" <?= ($getValue('ChucVu') ?? '') == 'Phó giám đốc' ? 'selected' : '' ?>>Phó giám đốc</option>
            <option value="Trưởng phòng" <?= ($getValue('ChucVu') ?? '') == 'Trưởng phòng' ? 'selected' : '' ?>>Trưởng phòng</option>
            <option value="Phó phòng" <?= ($getValue('ChucVu') ?? '') == 'Phó phòng' ? 'selected' : '' ?>>Phó phòng</option>
            <option value="Nhân viên IT" <?= ($getValue('ChucVu') ?? '') == 'Nhân viên IT' ? 'selected' : '' ?>>Nhân viên IT</option>
            <option value="Nhân viên kế toán" <?= ($getValue('ChucVu') ?? '') == 'Nhân viên kế toán' ? 'selected' : '' ?>>Nhân viên kế toán</option>
            <option value="Nhân viên Marketing" <?= ($getValue('ChucVu') ?? '') == 'Nhân viên Marketing' ? 'selected' : '' ?>>Nhân viên Marketing</option>
            <option value="Kỹ thuật viên" <?= ($getValue('ChucVu') ?? '') == 'Kỹ thuật viên' ? 'selected' : '' ?>>Kỹ thuật viên</option>
          </select>
          <?php if (isset($errors['ChucVu'])): ?>
            <div class="text-danger small mt-1"><?= $errors['ChucVu'] ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-4">
          <label for="Status" class="form-label">Trạng thái</label>
          <select class="form-select <?= isset($errors['Status']) ? 'is-invalid' : '' ?>" id="Status" name="Status">
            <option value="dang_lam" <?= ($getValue('Status') ?? 'dang_lam') == 'dang_lam' ? 'selected' : '' ?>>Đang làm</option>
            <option value="da_nghi" <?= ($getValue('Status') ?? '') == 'da_nghi' ? 'selected' : '' ?>>Đã nghỉ</option>
          </select>
          <?php if (isset($errors['Status'])): ?>
            <div class="text-danger small mt-1"><?= $errors['Status'] ?></div>
          <?php endif; ?>
        </div>

      </div>
    </div>
  </div>
</form>
<?php endif ?>