<?= $this->extend('layouts/main') ?>

<?php
/**
 * @var array $taiKhoan
 * @var array $taiKhoanDetail
 * @var \CodeIgniter\Pager\Pager $pager
 */
?>

<?= $this->section('content') ?>
<?php
$isSuperAdmin = (int) session()->get('IsSuperAdmin') === 1;
$currentId = (int) session()->get('MaTK');

?>

<!-- Tiêu đề -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Danh sách tài khoản</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">

      <!-- Header -->
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý tài khoản</h3>
        </div>
      </div>

      <!-- Bảng tài khoản -->
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Tên đăng nhập</th>
              <th>Mã nhân sự</th>
              <th>Họ tên</th>
              <th>Vai trò</th>
              <th>Trạng thái</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($taiKhoan)): ?>
              <?php foreach ($taiKhoan as $index => $item): ?>
                <tr>
                  <td><?= ($pager->getCurrentPage() - 1) * 10 + $index + 1 ?></td>

                  <td><?= esc($item['UserName'] ?? '') ?></td>

                  <td><?= esc($item['MaNhanSu'] ?? 'Không có') ?></td>

                  <td><?= esc($item['HoTen'] ?? 'Quản trị viên') ?></td>

                  <!-- Vai trò -->
                  <td>
                    <?php if ((int) ($item['IsSuperAdmin'] ?? 0) === 1): ?>
                      <span class="badge text-bg-danger">Super Admin</span>
                    <?php elseif (($item['Role'] ?? '') === 'admin'): ?>
                      <span class="badge text-bg-danger">Admin</span>
                    <?php elseif (($item['Role'] ?? '') === 'employee'): ?>
                      <span class="badge text-bg-primary">Employee</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Không xác định</span>
                    <?php endif ?>
                  </td>

                  <!-- Trạng thái -->
                  <td>
                    <?php if (($item['Status'] ?? '') === 'active'): ?>
                      <span class="badge text-bg-success">Hoạt động</span>
                    <?php elseif (($item['Status'] ?? '') === 'inactive'): ?>
                      <span class="badge text-bg-danger">Đã khóa</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Không xác định</span>
                    <?php endif ?>
                  </td>

                  <!-- Thao tác -->
                  <td class="text-nowrap">

                    <!-- Xem chi tiết-->
                    <?php if ((int) ($item['IsSuperAdmin'] ?? 0) !== 1): ?>
                      <a href="<?= base_url('tai-khoan/detail/' . $item['MaTK']) ?>"
                        class="btn btn-sm btn-info"
                        title="Xem chi tiết">
                        <i class="bi bi-eye"></i>
                      </a>
                    <?php endif; ?>

                    <?php
                    $isTargetSuperAdmin = (int) ($item['IsSuperAdmin'] ?? 0) === 1;
                    $isSelf = (int) $item['MaTK'] === $currentId;

                    $canEdit = !$isTargetSuperAdmin && !$isSelf && ($isSuperAdmin || ($item['Role'] ?? '') === 'employee');
                    ?>

                    <?php if ($canEdit): ?>
                      <form action="<?= base_url('tai-khoan/edit') ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="MaTK" value="<?= esc($item['MaTK']) ?>">
                        <button type="submit"
                          class="btn btn-sm btn-warning"
                          title="Sửa tài khoản">
                          <i class="bi bi-pencil-square"></i>
                        </button>
                      </form>
                    <?php endif ?>
                  </td>
                </tr>
              <?php endforeach ?>

            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-4">
                  Chưa có dữ liệu tài khoản.
                </td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>

        <!-- Phân trang -->
        <?php if ($pager->getPageCount() >= 1): ?>
          <?= $pager->only(['page'])->setPath('tai-khoan')->links('default', 'bootstrap_custom') ?>
        <?php endif; ?>

      </div>
    </div>

    <!-- Modal Xem chi tiết -->
    <div class="modal fade" id="detailAccountModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Thông tin tài khoản</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <?= $this->include('tai_khoan/modals/detail') ?>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              Đóng
            </button>
          </div>

        </div>
      </div>
    </div>
    <!-- Modal Sửa tài khoản -->
    <div class="modal fade" id="editAccountModal" tabindex="-1">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title">Sửa tài khoản</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body">
            <?= $this->include('tai_khoan/modals/edit') ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            <button type="submit" form="editAccountForm" class="btn btn-primary"> Lưu thay đổi </button>
          </div>
        </div>
      </div>
    </div>
    <script>
      window.accountPage = {
        openDetail: <?= !empty($taiKhoanDetail) ? 'true' : 'false' ?>,
        openEdit: <?= !empty($taiKhoanEdit) ? 'true' : 'false' ?>
      };
    </script>

    <script src="<?= base_url('assets/js/accounts.js') ?>"></script>

  </div>
</div>

<?= $this->endSection() ?>