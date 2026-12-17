<?php

/**
 * @var array $categoryEdit
 */

if (!empty($categoryEdit)):
  $errors = session()->getFlashdata('errors') ?? [];

  // Ưu tiên dữ liệu người dùng vừa nhập
  $getValue = function ($field) use ($categoryEdit) {
    return old($field, $categoryEdit[$field] ?? '');
  };
?>

  <form action="<?= base_url('danh-muc/update/' . $categoryEdit['MaDanhMuc']) ?>"
    method="POST"
    id="editCategoryForm">

    <?= csrf_field() ?>

    <input type="hidden" name="MaDanhMuc"
      value="<?= esc($categoryEdit['MaDanhMuc']) ?>">

    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Danh Mục</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">
          <!-- Tên danh mục -->
          <div class="col-md-12">
            <label for="editTenDanhMuc" class="form-label">
              Tên danh mục <span class="text-danger">*</span>
            </label>

            <input type="text"
              class="form-control <?= isset($errors['TenDanhMuc']) ? 'is-invalid' : '' ?>"
              id="editTenDanhMuc"
              name="TenDanhMuc"
              value="<?= esc($getValue('TenDanhMuc')) ?>"
              placeholder="Nhập tên danh mục">

            <?php if (isset($errors['TenDanhMuc'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['TenDanhMuc']) ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- Mô tả -->
          <div class="col-md-12">
            <label for="editMoTa" class="form-label">
              Mô tả
            </label>

            <textarea class="form-control"
              id="editMoTa"
              name="MoTa"
              rows="4"
              placeholder="Nhập mô tả danh mục..."><?= esc($getValue('MoTa')) ?></textarea>
          </div>

        </div>
      </div>
    </div>

  </form>

<?php endif; ?>