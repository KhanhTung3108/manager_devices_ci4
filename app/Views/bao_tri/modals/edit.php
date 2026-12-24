<?php

/**
 * @var array $baoTriEdit
 * @var array $employees
 * @var array $technicians
 */

if (!empty($baoTriEdit)):
  $errors = session()->getFlashdata('errors') ?? [];

  $isAdmin = session()->get('Role') === 'admin';

  // Ưu tiên dữ liệu người dùng vừa nhập
  $getValue = function ($field) use ($baoTriEdit) {
    return old($field, $baoTriEdit[$field] ?? '');
  };
?>

  <form action="<?= base_url('bao-tri/update/' . $getValue('MaBaoTri')) ?>"
    method="POST"
    id="editMaintenanceForm">

    <?= csrf_field() ?>

    <input type="hidden" name="MaTB"
      value="<?= esc($getValue('MaTB')) ?>">

    <!-- Thông tin thiết bị -->
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Thiết Bị</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-12">
            <label class="form-label">Thiết bị</label>

            <input type="text"
              class="form-control"
              value="<?= esc($getValue('MaTaiSan') . ' - ' . $getValue('TenThietBi')) ?>"
              readonly>
          </div>
        </div>
      </div>
    </div>

    <!-- Thông tin bảo trì -->
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Bảo Trì</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-6">
            <label for="editLoaiBaoTri" class="form-label">
              Loại bảo trì <span class="text-danger">*</span>
            </label>

            <select
              class="form-select <?= isset($errors['LoaiBaoTri']) ? 'is-invalid' : '' ?>"
              id="editLoaiBaoTri"
              name="LoaiBaoTri">

              <option value="">-- Chọn loại bảo trì --</option>

              <option value="sua_chua"
                <?= $getValue('LoaiBaoTri') == 'sua_chua' ? 'selected' : '' ?>>
                Sửa chữa
              </option>

              <option value="bao_duong"
                <?= $getValue('LoaiBaoTri') == 'bao_duong' ? 'selected' : '' ?>>
                Bảo dưỡng
              </option>
            </select>

            <?php if (isset($errors['LoaiBaoTri'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['LoaiBaoTri']) ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="col-md-6">
            <label for="editNgayBaoTri" class="form-label">
              Ngày bảo trì <span class="text-danger">*</span>
            </label>

            <input type="date"
              class="form-control <?= isset($errors['NgayBaoTri']) ? 'is-invalid' : '' ?>"
              id="editNgayBaoTri"
              name="NgayBaoTri"
              value="<?= esc($getValue('NgayBaoTri')) ?>">

            <?php if (isset($errors['NgayBaoTri'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['NgayBaoTri']) ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="col-md-12">
            <label for="editNoiDung" class="form-label">
              Nội dung bảo trì <span class="text-danger">*</span>
            </label>

            <textarea
              class="form-control <?= isset($errors['NoiDung']) ? 'is-invalid' : '' ?>"
              id="editNoiDung"
              name="NoiDung"
              rows="3"
              placeholder="Nhập nội dung bảo trì"><?= esc($getValue('NoiDung')) ?></textarea>

            <?php if (isset($errors['NoiDung'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['NoiDung']) ?>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

    <!-- Thông tin người báo hỏng -->
    <div class="card mb-3">
      <div class="card-header">
        <h5 class="card-title mb-0">Thông Tin Người Báo Hỏng</h5>
      </div>

      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-12">
            <label for="editNguoiBaoHong" class="form-label">
              Người báo hỏng <span class="text-danger">*</span>
            </label>

            <?php if ($isAdmin): ?>

              <!-- Admin được chọn người báo hỏng -->
              <select
                class="form-select <?= isset($errors['NguoiBaoHong']) ? 'is-invalid' : '' ?>"
                id="editNguoiBaoHong"
                name="NguoiBaoHong">

                <option value="">-- Chọn người báo hỏng --</option>

                <?php foreach ($employees as $employee): ?>
                  <option
                    value="<?= esc($employee['MaTK']) ?>"
                    <?= $getValue('NguoiBaoHong') == $employee['MaTK'] ? 'selected' : '' ?>>
                    <?= esc($employee['HoTen']) ?>
                  </option>
                <?php endforeach; ?>
              </select>

            <?php else: ?>

              <!-- Employee chỉ xem người báo hỏng của mình -->
              <input
                type="text"
                class="form-control"
                value="<?= esc($baoTriEdit['TenNguoiBaoHong'] ?? 'Không tìm thấy thông tin nhân viên') ?>"
                readonly>

              <input
                type="hidden"
                name="NguoiBaoHong"
                value="<?= esc($baoTriEdit['NguoiBaoHong'] ?? '') ?>">

            <?php endif; ?>

            <?php if (isset($errors['NguoiBaoHong'])): ?>
              <div class="invalid-feedback">
                <?= esc($errors['NguoiBaoHong']) ?>
              </div>
            <?php endif; ?>
          </div>

        </div>
      </div>
    </div>

  </form>

<?php endif; ?>