<?php if (!empty($employees)): ?>
  
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Nhân Viên</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="MaNhanSu" class="form-label">Mã Nhân Sự <span class="text-danger">*</span></label>
            <input type="text" class="form-control "
              value="<?= esc($employees['MaNhanSu'] ?? '') ?>"
              name="MaNhanSu" placeholder="Nhập mã nhân sự" readonly>
          </div>

          <div class="col-md-6">
            <label for="HoTen" class="form-label">Họ Tên</label>
              <input type="text" class="form-control "
                value="<?= esc($employees['HoTen'] ?? '') ?>"
                id="HoTen" name="HoTen" placeholder="Nhập họ tên nhân viên" readonly>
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
            <label for="Email" class="form-label">Email</label>
            <input type="email" class="form-control "
              value="<?= esc($employees['Email'] ?? '') ?>"
              id="Email" name="Email" placeholder="Nhập email" readonly>

          </div>

          <div class="col-md-4">
            <label for="SDT" class="form-label">Số điện thoại</label>
            <input type="text" class="form-control "
              value="<?= esc($employees['SDT'] ?? '') ?>"
              id="SDT" name="SDT" placeholder="Nhập số điện thoại" readonly>

          </div>

          <div class="col-md-4">
            <label for="ChucVu" class="form-label">Chức vụ</label>
            <input type="text" class="form-control "
              value="<?= esc($employees['ChucVu'] ?? '') ?>"
              id="ChucVu" name="ChucVu" readonly>
          </div>

          <div class="col-md-4">
            <label for="Status" class="form-label" disabled>Trạng thái</label>
            <input type="text" class="form-control "
              value="<?= esc($employees['Status'] ?? '') ?>"
              id="Status" name="Status" readonly>
          </div>

        </div>
      </div>
    </div>
<?php else: ?>
  <p class="text-danger">Không tìm thấy nhân viên!</p>
<?php endif ?>