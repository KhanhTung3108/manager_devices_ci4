<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$hoTen     = $nhanVien['HoTen'] ?? 'Quản trị viên';
$email     = $nhanVien['Email'] ?? $user['UserName'] ?? '';
$maNhanSu  = $nhanVien['MaNhanSu'] ?? 'N/A';
$sdt       = $nhanVien['SDT'] ?? 'Chưa cập nhật';
$chucVu    = $nhanVien['ChucVu'] ?? 'Quản trị viên';
$trangThai = $user['Status'] ?? 'inactive';
$vaiTro    = session()->get('Role') === 'admin' ? 'Quản trị viên' : 'Nhân viên';

$activeTab = session()->getFlashdata('activeTab') ?? 'personal-info';
$errors    = session()->getFlashdata('errors') ?? [];
?>

<div class="container-fluid">

  <!-- Tiêu đề -->
  <div class="row mb-3">
    <div class="col-12">
      <h3 class="mb-1 fw-semibold mt-5">Hồ sơ cá nhân</h3>
      <p class="text-muted mb-0">Quản lý thông tin tài khoản và bảo mật của bạn.</p>
    </div>
  </div>

  <div class="row">

    <!-- CỘT TRÁI: THÔNG TIN TÀI KHOẢN -->
    <div class="col-lg-4 mb-3">
      <div class="card card-primary card-outline h-100">
        <div class="card-body box-profile text-center">

          <!-- Avatar -->
          <div class="mb-3">
            <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
              <i class="bi bi-person-fill fs-1"></i>
            </div>
          </div>

          <h4 class="fw-semibold mb-1"><?= esc($hoTen) ?></h4>
          <p class="text-muted mb-2"><?= esc($chucVu) ?></p>

          <!-- Trạng thái -->
          <span class="badge <?= $trangThai === 'active' ? 'bg-success' : 'bg-secondary' ?>">
            <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i>
            <?= $trangThai === 'active' ? 'Đang hoạt động' : 'Ngừng hoạt động' ?>
          </span>

          <hr>

          <div class="text-start">

            <!-- Mã nhân sự -->
            <div class="d-flex align-items-start mb-3">
              <i class="bi bi-person-badge text-primary fs-5 me-2"></i>
              <div>
                <small class="text-muted d-block">Mã nhân sự</small>
                <strong><?= esc($maNhanSu) ?></strong>
              </div>
            </div>

            <!-- Email -->
            <div class="d-flex align-items-start mb-3">
              <i class="bi bi-envelope text-primary fs-5 me-2"></i>
              <div>
                <small class="text-muted d-block">Email</small>
                <strong><?= esc($email) ?></strong>
              </div>
            </div>

            <!-- Số điện thoại -->
            <div class="d-flex align-items-start mb-3">
              <i class="bi bi-telephone text-primary fs-5 me-2"></i>
              <div>
                <small class="text-muted d-block">Số điện thoại</small>
                <strong><?= esc($sdt) ?></strong>
              </div>
            </div>

            <!-- Vai trò -->
            <div class="d-flex align-items-start">
              <i class="bi bi-shield-check text-primary fs-5 me-2"></i>
              <div>
                <small class="text-muted d-block">Vai trò tài khoản</small>
                <strong><?= esc($vaiTro) ?></strong>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <!-- CỘT PHẢI: THÔNG TIN VÀ ĐỔI MẬT KHẨU -->
    <div class="col-lg-8 mb-3">
      <div class="card card-primary card-outline">

        <!-- Tab header -->
        <div class="card-header p-2">
          <ul class="nav nav-pills">

            <li class="nav-item">
              <button class="nav-link <?= $activeTab === 'personal-info' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#personal-info" type="button">
                <i class="bi bi-person me-1"></i>
                Thông tin cá nhân
              </button>
            </li>

            <li class="nav-item">
              <button class="nav-link <?= $activeTab === 'change-password' ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#change-password" type="button">
                <i class="bi bi-shield-lock me-1"></i>
                Đổi mật khẩu
              </button>
            </li>

          </ul>
        </div>

        <div class="card-body">
          <div class="tab-content">

            <!-- TAB 1: THÔNG TIN CÁ NHÂN -->
            <div class="tab-pane fade <?= $activeTab === 'personal-info' ? 'show active' : '' ?>" id="personal-info">

              <h5 class="fw-semibold mb-1">Thông tin nhân viên</h5>
              <p class="text-muted small mb-4">Thông tin tài khoản đang sử dụng trong hệ thống.</p>

              <div class="row">

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Họ và tên</label>
                  <input type="text" class="form-control" value="<?= esc($hoTen) ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Mã nhân sự</label>
                  <input type="text" class="form-control" value="<?= esc($maNhanSu) ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Email</label>
                  <input type="email" class="form-control" value="<?= esc($email) ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Số điện thoại</label>
                  <input type="text" class="form-control" value="<?= esc($sdt) ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Chức vụ</label>
                  <input type="text" class="form-control" value="<?= esc($chucVu) ?>" readonly>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label text-muted">Vai trò</label>
                  <input type="text" class="form-control" value="<?= esc($vaiTro) ?>" readonly>
                </div>

              </div>

              <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle me-2"></i>
                Thông tin cá nhân được quản lý bởi bộ phận quản trị. Nếu cần cập nhật, vui lòng liên hệ quản trị viên.
              </div>

            </div>

            <!-- TAB 2: ĐỔI MẬT KHẨU -->
            <div class="tab-pane fade <?= $activeTab === 'change-password' ? 'show active' : '' ?>" id="change-password">

              <h5 class="fw-semibold mb-1">Thay đổi mật khẩu</h5>
              <p class="text-muted small mb-4">Cập nhật mật khẩu để bảo vệ tài khoản của bạn.</p>

              <form action="<?= base_url('doi-mat-khau') ?>" method="post">

                <?= csrf_field() ?>

                <!-- MẬT KHẨU HIỆN TẠI -->
                <div class="mb-3">
                  <label class="form-label">Mật khẩu hiện tại</label>

                  <div class="input-group">
                    <input type="password" name="MatKhauCu" id="MatKhauCu" class="form-control <?= isset($errors['MatKhauCu']) ? 'is-invalid' : '' ?>" placeholder="Nhập mật khẩu hiện tại" autocomplete="current-password">

                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="MatKhauCu">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>

                  <?php if (isset($errors['MatKhauCu'])): ?>
                    <div class="text-danger small mt-1"><?= esc($errors['MatKhauCu']) ?></div>
                  <?php endif; ?>
                </div>

                <!-- MẬT KHẨU MỚI -->
                <div class="mb-3">
                  <label class="form-label">Mật khẩu mới</label>

                  <div class="input-group">
                    <input type="password" name="MatKhauMoi" id="MatKhauMoi" class="form-control <?= isset($errors['MatKhauMoi']) ? 'is-invalid' : '' ?>" placeholder="Nhập mật khẩu mới" autocomplete="new-password">

                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="MatKhauMoi">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>

                  <?php if (isset($errors['MatKhauMoi'])): ?>
                    <div class="text-danger small mt-1"><?= esc($errors['MatKhauMoi']) ?></div>
                  <?php endif; ?>

                  <small class="text-muted">Mật khẩu phải có ít nhất 6 ký tự.</small>
                </div>

                <!-- XÁC NHẬN MẬT KHẨU -->
                <div class="mb-4">
                  <label class="form-label">Xác nhận mật khẩu mới</label>

                  <div class="input-group">
                    <input type="password" name="XacNhanMatKhau" id="XacNhanMatKhau" class="form-control <?= isset($errors['XacNhanMatKhau']) ? 'is-invalid' : '' ?>" placeholder="Nhập lại mật khẩu mới" autocomplete="new-password">

                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="XacNhanMatKhau">
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>

                  <?php if (isset($errors['XacNhanMatKhau'])): ?>
                    <div class="text-danger small mt-1"><?= esc($errors['XacNhanMatKhau']) ?></div>
                  <?php endif; ?>
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-shield-check me-1"></i>
                  Cập nhật mật khẩu
                </button>

              </form>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- JAVASCRIPT HIỆN / ẨN MẬT KHẨU -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-password').forEach(function(button) {
      button.addEventListener('click', function() {
        const targetId = this.dataset.target;
        const input = document.getElementById(targetId);
        const icon = this.querySelector('i');

        if (!input || !icon) return;

        if (input.type === 'password') {
          input.type = 'text';
          icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
          input.type = 'password';
          icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
      });
    });
  });
</script>

<?= $this->endSection() ?>