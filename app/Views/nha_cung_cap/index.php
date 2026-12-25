<?= $this->extend('layouts/main') ?>
<?php
/**
 * @var array $thietBi
 * @var array $danhmuc
 * @var array $nhaCungCap
 * @var array $filters
 * @var \CodeIgniter\Pager\Pager $pager
 * @var array $device
 * @var array $isTrash
 * @var string $countTrash
 */

use Config\Pager;

?>
<?= $this->section('content') ?>

<!-- Tiêu đề trang -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="card-title mb-0">
      <?= $isTrash ? 'Nhà cung cấp đã xóa' : 'Quản lý nhà cung cấp' ?>
    </h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý nhà cung cấp</h3>

          <div class="card-tools d-flex gap-2">
            <?php if (!$isTrash): ?>

              <a href="<?= base_url('nha-cung-cap/trash') ?>"
                class="btn btn-secondary btn-sm position-relative">
                <i class="bi bi-trash3"></i> Thùng rác

                <?php if ($countTrash > 0): ?>
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $countTrash ?>
                  </span>
                <?php endif; ?>
              </a>

              <button type="button" class="btn btn-primary btn-sm"
                data-bs-toggle="modal" data-bs-target="#createSupplierModal">
                <i class="bi bi-plus-lg"></i> Thêm nhà cung cấp
              </button>

            <?php else: ?>

              <a href="<?= base_url('nha-cung-cap') ?>"
                class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại danh sách
              </a>

            <?php endif; ?>
          </div>
        </div>
      </div>

      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Tên nhà cung cấp</th>
              <th>SDT</th>
              <th>Email</th>
              <th>Địa chỉ</th>
              <th>Mô tả</th>
              <th>Ngày tạo</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($nhaCungCap)): ?>
              <?php foreach ($nhaCungCap as $index => $item): ?>
                <tr>
                  <td><?= ($pager->getCurrentPage() - 1) * 10 + $index + 1 ?></td>
                  <td><?= esc($item['TenNCC']) ?></td>
                  <td><?= esc($item['SDT'] ?? '') ?></td>
                  <td><?= esc($item['Email'] ?? '') ?></td>
                  <td><?= esc($item['DiaChi'] ?? '') ?></td>
                  <td><?= esc($item['MoTa'] ?? '') ?></td>
                  <td><?= esc($item['NgayTao'] ?? '') ?></td>

                  <td class="text-nowrap">

                    <?php if ($isTrash): ?>

                      <button type="button" class="btn btn-success btn-sm" onclick="confirmSupplierTrashAction(
                '<?= base_url('nha-cung-cap/restore/' . $item['MaNCC']) ?>',
                'Bạn có chắc chắn muốn khôi phục nhà cung cấp này?', 'Khôi phục', 'btn-success')">
                        <i class="bi bi-arrow-counterclockwise"></i>
                      </button>

                      <button type="button" class="btn btn-danger btn-sm"
                        onclick="confirmSupplierTrashAction(
                '<?= base_url('nha-cung-cap/force-delete/' . $item['MaNCC']) ?>',
                'Nhà cung cấp sẽ bị xóa vĩnh viễn và không thể khôi phục. Bạn có chắc chắn?', 'Xóa vĩnh viễn', 'btn-danger' )">
                        <i class="bi bi-trash3-fill"></i>
                      </button>

                    <?php else: ?>

                      <!-- Xem -->
                      <a href="<?= base_url('nha-cung-cap/detail/' . $item['MaNCC']) ?>"
                        class="btn btn-sm btn-info" title="Xem chi tiết">
                        <i class="bi bi-eye"></i>
                      </a>

                      <!-- Sửa -->
                      <form action="<?= base_url('nha-cung-cap/edit') ?>"
                        method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="MaNCC"
                          value="<?= esc($item['MaNCC']) ?>">

                        <button type="submit" class="btn btn-warning btn-sm"
                          title="Chỉnh sửa">
                          <i class="bi bi-pencil-square"></i>
                        </button>
                      </form>

                      <!-- Xóa -->
                      <button type="button" class="btn btn-danger btn-sm"
                        title="Xóa"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteSupplierModal"
                        data-id="<?= esc($item['MaNCC']) ?>"
                        data-name="<?= esc($item['TenNCC']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>

                    <?php endif ?>

                  </td>

                </tr>
              <?php endforeach ?>
            <?php else: ?>
              <tr>
                <td colspan="9" class="text-center text-muted py-4">
                  Chưa có dữ liệu nhà cung cấp.
                </td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>

        <!-- Phân trang-->
        <?php if ($pager !== null && $pager->getPageCount() >= 1): ?>
          <?= $pager->only(['page'])
            ->setPath($isTrash ? 'nha-cung-cap/trash' : 'nha-cung-cap')
            ->links('default', 'bootstrap_custom') ?>
        <?php endif ?>

        <!-- Modal Thêm nhà cung cấp -->
        <div class="modal fade" id="createSupplierModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Thêm nhà cung cấp mới</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nha_cung_cap/modals/create') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" form="createSuplierForm" class="btn btn-primary">
                  <i class="bi bi-plus-lg me-1"></i>Thêm nhà cung cấp</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Xem chi tiết -->
        <div class="modal fade" id="detailSupplierModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Thông tin nhà cung cấp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nha_cung_cap/modals/detail') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal Sửa -->
        <div class="modal fade" id="editSupplierModal" tabindex="-1">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Sửa thông tin nhà cung cấp</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('nha_cung_cap/modals/edit') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#confirmEditSupplierModal">
                  Lưu thay đổi
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal xác nhận cập nhật -->
        <div class="modal fade" id="confirmEditSupplierModal" tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác nhận cập nhật</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                Bạn có chắc chắn muốn cập nhật thông tin nhà cung cấp này không?
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                  data-bs-dismiss="modal">
                  Hủy
                </button>

                <button type="submit" form="editSupplierForm"
                  class="btn btn-primary">
                  Xác nhận cập nhật
                </button>
              </div>

            </div>
          </div>
        </div>
        <!-- Modal Xóa -->
        <div class="modal fade" id="deleteSupplierModal" tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác Nhận Xóa</h5>

                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <form method="POST" id="deleteSupplierForm" data-url="<?= base_url('nha-cung-cap/delete') ?>">
                <?= csrf_field() ?>

                <div class="modal-body">
                  Bạn có chắc chắn muốn xóa nhà cung cấp
                  <strong id="deleteSupplierName"></strong> không?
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
        <!-- Modal xác nhận Thùng rác -->
        <div class="modal fade" id="supplierTrashActionModal" tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác nhận thao tác</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <form method="POST" id="supplierTrashActionForm">
                <?= csrf_field() ?>

                <div class="modal-body">
                  <span id="supplierTrashActionMessage"></span>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Hủy
                  </button>

                  <button type="submit" class="btn btn-danger"
                    id="supplierTrashActionButton">
                    Xác nhận
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
        <script>
          window.supplierPage = {
            openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
            openDetail: <?= !empty($supplier) ? 'true' : 'false' ?>,
            openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>
          };
        </script>
        <script src="<?= base_url('assets/js/supplier.js') ?>"></script>

        <?= $this->endSection() ?>