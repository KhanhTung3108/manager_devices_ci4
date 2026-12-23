<?php if (!empty($taiKhoanDetail)): ?>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Tài Khoản</h5>
    </div>
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-6">
          <label for="MaTK" class="form-label">Mã Tài Khoản</label>
          <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['MaTK'] ?? '') ?>" id="MaTK" name="MaTK" readonly>
        </div>

        <div class="col-md-6">
          <label for="UserName" class="form-label">Tên Đăng Nhập</label>
          <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['UserName'] ?? '') ?>" id="UserName" name="UserName" readonly>
        </div>

        <div class="col-md-6">
          <label for="Role" class="form-label">Vai Trò</label>
          <input type="text" class="form-control" value="<?= esc(($taiKhoanDetail['Role'] ?? '') === 'admin' ? 'Quản trị viên' : 'Nhân viên') ?>" id="Role" name="Role" readonly>
        </div>

        <div class="col-md-6">
          <label for="Status" class="form-label">Trạng Thái</label>
          <input type="text" class="form-control" value="<?= esc(($taiKhoanDetail['Status'] ?? '') === 'active' ? 'Đang hoạt động' : 'Ngừng hoạt động') ?>" id="Status" name="Status" readonly>
        </div>
      </div>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header">
      <h5 class="card-title mb-0">Thông Tin Nhân Viên Liên Kết</h5>
    </div>
    <div class="card-body">
      <?php if (!empty($taiKhoanDetail['MaNhanSu'])): ?>
        <div class="row g-3">
          <div class="col-md-6">
            <label for="MaNhanSu" class="form-label">Mã Nhân Sự</label>
            <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['MaNhanSu'] ?? '') ?>" id="MaNhanSu" name="MaNhanSu" readonly>
          </div>

          <div class="col-md-6">
            <label for="HoTen" class="form-label">Họ Tên</label>
            <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['HoTen'] ?? '') ?>" id="HoTen" name="HoTen" readonly>
          </div>

          <div class="col-md-4">
            <label for="Email" class="form-label">Email</label>
            <input type="email" class="form-control" value="<?= esc($taiKhoanDetail['Email'] ?? '') ?>" id="Email" name="Email" readonly>
          </div>

          <div class="col-md-4">
            <label for="SDT" class="form-label">Số Điện Thoại</label>
            <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['SDT'] ?? '') ?>" id="SDT" name="SDT" readonly>
          </div>

          <div class="col-md-4">
            <label for="ChucVu" class="form-label">Chức Vụ</label>
            <input type="text" class="form-control" value="<?= esc($taiKhoanDetail['ChucVu'] ?? '') ?>" id="ChucVu" name="ChucVu" readonly>
          </div>
        </div>
      <?php else: ?>
        <p class="text-muted mb-0">Tài khoản này chưa liên kết với nhân viên nào.</p>
      <?php endif; ?>
    </div>
  </div>

<?php else: ?>
  <p class="text-danger">Không tìm thấy tài khoản!</p>
<?php endif; ?>