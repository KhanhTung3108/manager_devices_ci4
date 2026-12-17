<?php

/**
 * @var array $errors
 */

$errors = session()->getFlashdata('errors') ?? [];
?>
<form action="<?= base_url('danh-muc/store') ?>" method="POST" id="createCategoryForm">
  <?= csrf_field() ?>
<div class="card mb-3">
    <div class="card-body">
      <div class="row g-3">
        <div class="col-md-12">
          <label for="TenDanhMuc" class="form-label">Tên Danh Mục<span class="text-danger">*</span></label>
          <input type="text" class="form-control <?= isset($errors['TenDanhMuc']) ? 'is-invalid' : '' ?>" id="TenDanhMuc"
            value="<?= esc(old('TenDanhMuc') ?? '') ?>"
            name="TenDanhMuc" placeholder="Nhập tên danh mục">
          <?php if (isset($errors['TenDanhMuc'])): ?>
            <div class="text-danger small mt-1"><?= esc($errors['TenDanhMuc']) ?></div>
          <?php endif; ?>
        </div>

        <div class="col-md-12">
          <label for="MoTa" class="form-label">Mô tả</label>
          <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Nhập mô tả danh mục..."><?= esc(old('MoTa') ?? '') ?></textarea>
        </div>

      </div>
    </div>
  </div>
</form>