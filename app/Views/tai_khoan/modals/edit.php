<?php
$errors = session()->getFlashdata('errors') ?? [];
$isSuperAdmin = (int) session()->get('IsSuperAdmin') === 1;
?>

<?php if (!empty($taiKhoanEdit)): ?>
  <form id="editAccountForm" action="<?= base_url('tai-khoan/update/' . $taiKhoanEdit['MaTK']) ?>" method="POST">
    <?= csrf_field() ?>

    <div class="mb-3">
      <label class="form-label">Tên đăng nhập</label>
      <input type="text" class="form-control" value="<?= esc($taiKhoanEdit['UserName']) ?>" readonly>
    </div>

    <div class="mb-3">
      <label for="Role" class="form-label">Vai trò <span class="text-danger">*</span></label>
      <?php if ($isSuperAdmin): ?>
        <select class="form-select <?= isset($errors['Role']) ? 'is-invalid' : '' ?>" id="Role" name="Role">
          <option value="admin" <?= $taiKhoanEdit['Role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
          <option value="employee" <?= $taiKhoanEdit['Role'] === 'employee' ? 'selected' : '' ?>>Employee</option>
        </select>
        <?php if (isset($errors['Role'])): ?>
          <div class="invalid-feedback"><?= esc($errors['Role']) ?></div>
        <?php endif; ?>
      <?php else: ?>
        <input type="text" class="form-control" value="Employee" readonly>
      <?php endif; ?>
    </div>

    <div class="mb-3">
      <label for="Status" class="form-label">Trạng thái <span class="text-danger">*</span></label>
      <select class="form-select <?= isset($errors['Status']) ? 'is-invalid' : '' ?>" id="Status" name="Status">
        <option value="active" <?= $taiKhoanEdit['Status'] === 'active' ? 'selected' : '' ?>>Hoạt động</option>
        <option value="inactive" <?= $taiKhoanEdit['Status'] === 'inactive' ? 'selected' : '' ?>>Khóa tài khoản</option>
      </select>
      <?php if (isset($errors['Status'])): ?>
        <div class="invalid-feedback"><?= esc($errors['Status']) ?></div>
      <?php endif; ?>
    </div>

    <div class="alert alert-info mb-0">
      <i class="bi bi-info-circle me-1"></i>
      Tên đăng nhập và mật khẩu không thể thay đổi tại chức năng này.
    </div>
  </form>
<?php endif; ?>