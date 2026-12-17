<?php

/**
 * @var array $errors
 *@var array $supplierEdit
 */
if (!empty($supplierEdit)):
  $errors = session()->getFlashdata('errors') ?? [];

  // Ưu tiên dữ liệu người dùng vừa nhập
  $getValue = function ($field) use ($supplierEdit) {
    return old($field, $supplierEdit[$field] ?? '');
  };
?>
  <form action="<?= base_url('nha-cung-cap/update/' .$supplierEdit['MaNCC']) ?>" method="POST" id="editSupplierForm">
    <?= csrf_field() ?>
    <div class="card mb-3">
      <div class="card-body">
        <div class="row g-3">
          <input type="hidden" name="MaNCC"
            value="<?= esc($getValue('MaNCC')) ?>">

          <div class="col-md-6">
            <label for="TenNCC" class="form-label">Tên Nhà Cung Cấp<span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= isset($errors['TenNCC']) ? 'is-invalid' : '' ?>" id="TenNCC"
              value="<?= esc($getValue('TenNCC') ?? '') ?>"
              name="TenNCC" placeholder="Nhập tên nhà cung cấp">
            <?php if (isset($errors['TenNCC'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['TenNCC']) ?></div>
            <?php endif; ?>
          </div>

          <div class="col-md-6">
            <label for="SDT" class="form-label">Số Điện Thoại<span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= isset($errors['SDT']) ? 'is-invalid' : '' ?>" id="SDT"
              value="<?= esc($getValue('SDT') ?? '') ?>"
              name="SDT" placeholder="Nhập tên số điện thoại">
            <?php if (isset($errors['SDT'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['SDT']) ?></div>
            <?php endif; ?>
          </div>

          <div class="col-md-6">
            <label for="Email" class="form-label">Email<span class="text-danger">*</span></label>
            <input type="text" class="form-control <?= isset($errors['Email']) ? 'is-invalid' : '' ?>" id="Email"
              value="<?= esc($getValue('Email') ?? '') ?>"
              name="Email" placeholder="Nhập email">
            <?php if (isset($errors['Email'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['Email']) ?></div>
            <?php endif; ?>
          </div>

          <div class="col-md-6">
            <label for="DiaChi" class="form-label">Địa Chỉ</label>
            <input type="text" class="form-control <?= isset($errors['DiaChi']) ? 'is-invalid' : '' ?>" id="DiaChi"
              value="<?= esc($getValue('DiaChi') ?? '') ?>"
              name="DiaChi" placeholder="Nhập địa chỉ">
            <?php if (isset($errors['DiaChi'])): ?>
              <div class="text-danger small mt-1"><?= esc($errors['DiaChi']) ?></div>
            <?php endif; ?>
          </div>

          <div class="col-md-12">
            <label for="MoTa" class="form-label">Mô tả</label>
            <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả nhà cung cấp..."><?= esc($getValue('MoTa') ?? '') ?></textarea>
          </div>

        </div>
      </div>
    </div>
  </form>
<?php endif; ?>