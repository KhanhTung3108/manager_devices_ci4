<?php if (!empty($supplier)): ?>
  <div class="card mb-3">
    <div class="card-body">
      <div class="row g-3">

        <div class="col-md-6">
          <label for="TenNCC" class="form-label">Tên Nhà Cung Cấp</label>
          <input type="text" class="form-control " id="TenNCC"
            value="<?= esc($supplier['TenNCC'] ?? '') ?>"
            name="TenNCC" placeholder="Nhập tên nhà cung cấp" readonly>
        </div>

        <div class="col-md-6">
          <label for="SDT" class="form-label">Số Điện Thoại</label>
          <input type="text" class="form-control" id="SDT"
            value="<?= esc($supplier['SDT'] ?? '') ?>"
            name="SDT" placeholder="Nhập tên số điện thoại" readonly>

        </div>

        <div class="col-md-6">
          <label for="Email" class="form-label">Email</label>
          <input type="text" class="form-control " id="Email"
            value="<?= esc($supplier['Email'] ?? '') ?>"
            name="Email" placeholder="Nhập email" readonly>

        </div>

        <div class="col-md-6">
          <label for="DiaChi" class="form-label">Địa Chỉ</label>
          <input type="text" class="form-control " id="DiaChi"
            value="<?= esc($supplier['DiaChi'] ?? '') ?>"
            name="DiaChi" placeholder="Nhập địa chỉ" readonly>
        </div>

        <div class="col-md-12">
          <label for="MoTa" class="form-label">Mô tả</label>
          <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả nhà cung cấp..." readonly><?= esc($supplier['MoTa'] ?? '') ?></textarea>
        </div>

      </div>
    </div>
  </div>
<?php else: ?>
  <p class="text-danger">Không tìm thấy nhà cung cấp!</p>
<?php endif ?>