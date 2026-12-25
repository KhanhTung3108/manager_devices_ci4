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

<!-- Tiêu đề trang -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Danh mục thiết bị</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <!-- Card quản lý danh mục -->
    <div class="card">

      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title">
            <?= !empty($isTrash) ? 'Danh mục đã xóa' : 'Quản lý danh mục' ?>
          </h3>

          <div class="card-tools d-flex gap-2">
            <?php if (empty($isTrash)): ?>
              <a href="<?= base_url('danh-muc/trash') ?>" class="btn btn-secondary btn-sm position-relative">
                <i class="bi bi-trash3"></i> Thùng rác

                <?php if (!empty($countTrash)): ?>
                  <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?= $countTrash ?>
                  </span>
                <?php endif; ?>
              </a>

              <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
                <i class="bi bi-plus-lg"></i> Thêm danh mục
              </button>
            <?php else: ?>
              <a href="<?= base_url('danh-muc') ?>" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại danh sách
              </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Bảng danh mục -->
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Tên danh mục</th>
              <th>Mô tả</th>
              <th>Thời gian tạo</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($danhmuc)): ?>

              <?php foreach ($danhmuc as $index => $item): ?>
                <tr>
                  <td><?= ($pager->getCurrentPage() - 1) * 10 + $index + 1 ?></td>
                  <td>
                    <?= esc($item['TenDanhMuc']) ?>
                  </td>

                  <td>
                    <?= esc($item['MoTa'] ?? '') ?>
                  </td>

                  <td>
                    <?= esc($item['NgayTao'] ?? '') ?>
                  </td>

                  <td>
                    <?php if (!empty($isTrash)): ?>
                      <div class="d-inline-flex gap-1">
                        <!-- Khôi phục -->
                        <button type="button" class="btn btn-success btn-sm"
                          onclick="confirmTrashAction('<?= base_url('danh-muc/restore/' . $item['MaDanhMuc']) ?>'
                          , 'Khôi phục danh mục này?', 'Khôi phục', 'btn-success')">
                          <i class="bi bi-arrow-counterclockwise"></i>
                        </button>

                        <!-- Xóa vĩnh viễn -->
                        <button type="button" class="btn btn-danger btn-sm"
                          onclick="confirmTrashAction('<?= base_url('danh-muc/force-delete/' . $item['MaDanhMuc']) ?>',
                           'Danh mục sẽ bị xóa vĩnh viễn và không thể khôi phục. Bạn có chắc chắn?', 'Xóa vĩnh viễn', 'btn-danger')">
                          <i class="bi bi-trash3-fill"></i>
                        </button>

                      <?php else: ?>
                        <!-- Xem -->
                        <a href="<?= base_url('danh-muc/detail/' . $item['MaDanhMuc']) ?>"
                          class="btn btn-sm btn-info"
                          title="Xem chi tiết">
                          <i class="bi bi-eye"></i>
                        </a>

                        <!-- Sửa -->
                        <form action="<?= base_url('danh-muc/edit') ?>" method="POST" class="d-inline">
                          <?= csrf_field() ?>

                          <input
                            type="hidden"
                            name="MaDanhMuc"
                            value="<?= esc($item['MaDanhMuc']) ?>">

                          <button
                            type="submit"
                            class="btn btn-warning btn-sm"
                            title="Chỉnh sửa">
                            <i class="bi bi-pencil-square"></i>
                          </button>
                        </form>

                        <!-- Xóa -->
                        <button type="button"
                          class="btn btn-danger btn-sm"
                          title="Xóa"
                          data-bs-toggle="modal"
                          data-bs-target="#deleteCategoryModal"
                          data-id="<?= esc($item['MaDanhMuc']) ?>"
                          data-name="<?= esc($item['TenDanhMuc']) ?>">
                          <i class="bi bi-trash"></i>
                        </button>
                      <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach ?>

            <?php else: ?>

              <tr>
                <td colspan="5" class="text-center text-muted py-4">
                  Chưa có dữ liệu danh mục.
                </td>
              </tr>

            <?php endif ?>
          </tbody>
        </table>

        <?php if ($pager !== null && $pager->getPageCount() >= 1): ?>
          <?= $pager->only(['page'])
            ->setPath(!empty($isTrash) ? 'danh-muc/trash' : 'danh-muc')
            ->links('default', 'bootstrap_custom') ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php if (empty($isTrash)): ?>
  <!-- Modal thêm danh mục -->
  <div class="modal fade" id="createCategoryModal" tabindex="-1"
    aria-labelledby="createCategoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="createCategoryModalLabel">
            Thêm Danh Mục Mới
          </h5>

          <button type="button" class="btn-close"
            data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <?= $this->include('danh_muc/modals/create') ?>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
            data-bs-dismiss="modal">
            Đóng
          </button>

          <button type="submit" form="createCategoryForm" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Thêm Danh Mục</button>
        </div>

      </div>
    </div>
  </div>


  <!-- Modal xem danh mục -->
  <div class="modal fade" id="detailCategoryModal" tabindex="-1"
    aria-labelledby="detailCategoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="detailCategoryModalLabel">
            Thông Tin Danh Mục
          </h5>

          <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <?= $this->include('danh_muc/modals/detail') ?>
        </div>

      </div>
    </div>
  </div>


  <!-- Modal sửa danh mục -->
  <div class="modal fade" id="editCategoryModal" tabindex="-1"
    aria-labelledby="editCategoryModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title" id="editCategoryModalLabel">
            Sửa Thông Tin Danh Mục
          </h5>

          <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <?= $this->include('danh_muc/modals/edit') ?>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
            data-bs-dismiss="modal">
            Đóng
          </button>

          <button type="button" class="btn btn-primary"
            data-bs-toggle="modal"
            data-bs-target="#confirmEditCategoryModal">
            Lưu thay đổi
          </button>
        </div>

      </div>
    </div>
  </div>
  <!-- Modal xác nhận cập nhật -->
  <div class="modal fade" id="confirmEditCategoryModal" tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Xác nhận cập nhật</h5>
          <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          Bạn có chắc chắn muốn cập nhật thông tin danh mục này không?
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
            data-bs-dismiss="modal">
            Hủy
          </button>

          <button type="submit" form="editCategoryForm"
            class="btn btn-primary">
            Xác nhận cập nhật
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- Modal xóa danh mục -->
  <!-- Modal xóa danh mục -->
  <div class="modal fade" id="deleteCategoryModal" tabindex="-1"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">

        <div class="modal-header">
          <h5 class="modal-title">Xác Nhận Xóa</h5>

          <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>
        </div>

        <form method="POST" id="deleteCategoryForm" data-url="<?= base_url('danh-muc/delete') ?>">
          <?= csrf_field() ?>

          <div class="modal-body">
            Bạn có chắc chắn muốn xóa danh mục
            <strong id="deleteCategoryName"></strong> không?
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
<?php endif; ?>
<div class="modal fade" id="trashActionModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận thao tác</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" id="trashActionForm">
        <?= csrf_field() ?>

        <div class="modal-body" id="trashActionMessage"></div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
          <button type="submit" id="trashActionButton" class="btn">Xác nhận</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  window.categoryPage = {
    openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
    openDetail: <?= !empty($category) ? 'true' : 'false' ?>,
    openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>
  };
</script>
<script src="<?= base_url('assets/js/category.js') ?>"></script>

<?= $this->endSection() ?>