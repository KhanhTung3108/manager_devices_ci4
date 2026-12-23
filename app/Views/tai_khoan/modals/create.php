<?php
$errors = session()->getFlashdata('errors') ?? [];
?>

<div class="card mb-0">
  <div class="card-header">
    <h5 class="card-title mb-0">Thông Tin Tài Khoản</h5>
  </div>

  <div class="card-body">
    <form action="<?= base_url('tai-khoan/store') ?>" method="POST">
      <?= csrf_field() ?>

      <div class="mb-3">
        <label for="UserName" class="form-label">
          Tên đăng nhập <span class="text-danger">*</span>
        </label>
        <input type="text" class="form-control <?= isset($errors['UserName']) ? 'is-invalid' : '' ?>" id="UserName" name="UserName" value="<?= esc(old('UserName') ?? '') ?>" placeholder="Nhập tên đăng nhập">

        <?php if (isset($errors['UserName'])): ?>
          <div class="invalid-feedback">
            <?= esc($errors['UserName']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label for="PassWord" class="form-label">
          Mật khẩu <span class="text-danger">*</span>
        </label>
        <input type="password" class="form-control <?= isset($errors['PassWord']) ? 'is-invalid' : '' ?>"
          id="PassWord" name="PassWord" placeholder="Nhập mật khẩu (ít nhất 6 ký tự)">

        <?php if (isset($errors['PassWord'])): ?>
          <div class="invalid-feedback">
            <?= esc($errors['PassWord']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="mb-3">
        <label for="ConfirmPassword" class="form-label">
          Xác nhận mật khẩu <span class="text-danger">*</span>
        </label>
        <input type="password" class="form-control <?= isset($errors['ConfirmPassword']) ? 'is-invalid' : '' ?>" id="ConfirmPassword" name="ConfirmPassword" placeholder="Nhập lại mật khẩu">

        <?php if (isset($errors['ConfirmPassword'])): ?>
          <div class="invalid-feedback">
            <?= esc($errors['ConfirmPassword']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="alert alert-info mb-0">
        <i class="bi bi-info-circle me-1"></i>
        Tài khoản được tạo sẽ có vai trò <strong>Admin</strong> và trạng thái <strong>Hoạt động</strong>.
      </div>

      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Hủy
        </button>

        <button type="submit" class="btn btn-primary">
          <i class="bi bi-plus-circle me-1"></i> Thêm tài khoản
        </button>
      </div>
    </form>
  </div>
</div>