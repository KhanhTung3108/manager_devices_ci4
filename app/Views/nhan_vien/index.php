<?= $this->extend('layouts/main') ?>
<?php
/**
 * @var array $thietBi
 * @var array $danhmuc
 * @var array $nhaCungCap
 * @var array $filters
 * @var \CodeIgniter\Pager\Pager $pager
 * @var array $device
 */

use Config\Pager;

?>
<?= $this->section('content') ?>

<!-- Tiêu đề -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Danh sách nhân viên</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý nhân viên</h3>

          <div class="card-tools">
            <button type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createEmployeesModal">
              <i class="bi bi-plus-lg"></i> Thêm nhân viên
            </button>
          </div>
        </div>
      </div>

      <!-- Bảng nhân viên -->
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Mã nhân sự</th>
              <th>Họ tên</th>
              <th>Email</th>
              <th>SDT</th>
              <th>Chức vụ</th>
              <th>Trạng thái</th>
              <th>Ngày tạo</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($nhanVien)): ?>
              <?php foreach ($nhanVien as $index => $item): ?>
                <tr>
                  <td><?= $index + 1 ?></td>
                  <td><?= esc($item['MaNhanSu'] ?? '') ?></td>
                  <td><?= esc($item['HoTen'] ?? '') ?></td>
                  <td><?= esc($item['Email'] ?? '') ?></td>
                  <td><?= esc($item['SDT'] ?? '') ?></td>
                  <td><?= esc($item['ChucVu'] ?? '') ?></td>

                  <td>
                    <?php if (($item['Status'] ?? '') === 'dang_lam'): ?>
                      <span class="badge text-bg-success">Đang làm</span>
                    <?php elseif (($item['Status'] ?? '') === 'da_nghi'): ?>
                      <span class="badge text-bg-danger">Đã nghỉ</span>
                    <?php else: ?>
                      <span class="badge text-bg-secondary">Không xác định</span>
                    <?php endif ?>
                  </td>

                  <td><?= esc($item['NgayTao'] ?? '') ?></td>

                  <td class="text-nowrap">
                    <a href="<?= base_url('nhan-vien/detail/' . $item['MaNV']) ?>"
                      class="btn btn-sm btn-info"
                      title="Xem chi tiết">
                      <i class="bi bi-eye"></i>
                    </a>

                    <!-- Sưuar -->
                    <form action="<?= base_url('nhan-vien/edit') ?>" method="POST" class="d-inline">

                      <input
                        type="hidden"
                        name="MaNV"
                        value="<?= esc($item['MaNV']) ?>">
                      <button
                        type="submit"
                        class="btn btn-warning btn-sm"
                        title="Chỉnh sửa">
                        <i class="bi bi-pencil-square"></i>
                      </button>
                    </form>
                    <!-- xóa  -->
                    <button type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteEmployeesModal"
                      data-id="<?= esc($item['MaNV']) ?>"
                      data-name="<?= esc($item['HoTen']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center text-muted py-4">
                  Chưa có dữ liệu nhân viên.
                </td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>

        <!-- Phân trang-->
        <?php if ($pager->getPageCount() >= 1): ?>
          <?= $pager->only(['page'])->setPath('nhan-vien')->links('default', 'bootstrap_custom') ?>
        <?php endif; ?>

        <!-- Modal Thêm nhân viên -->
        <div class="modal fade" id="createEmployeesModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Thêm nhân viên mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nhan_vien/modals/create') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" form="createEmployeesForm" class="btn btn-primary">
                  <i class="bi bi-plus-lg me-1"></i>Thêm nhân viên</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Xem chi tiết -->
        <div class="modal fade" id="detailEmployeesModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Thông tin nhân viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nhan_vien/modals/detail') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Sửa -->
        <div class="modal fade" id="editEmployeesModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Sửa thông tin nhân viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nhan_vien/modals/edit') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" form="editEmployeesForm" class="btn btn-primary">Lưu thay đổi</button>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal Xóa -->
        <div class="modal fade" id="deleteEmployeesModal" tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác Nhận Xóa</h5>

                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <form method="POST" id="deleteEmployeesForm" data-url="<?= base_url('nhan-vien/delete') ?>">
                <?= csrf_field() ?>

                <div class="modal-body">
                  Bạn có chắc chắn muốn xóa nhân viên
                  <strong id="deleteEmployeesName"></strong> không?
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Hủy
                  </button>

                  <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i> Xóa
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
        <script>
          window.employeesPage = {
            openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
            openDetail: <?= !empty($employees) ? 'true' : 'false' ?>,
            openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>
          };
        </script>
        <script src="<?= base_url('assets/js/employees.js') ?>"></script>

        <?= $this->endSection() ?>