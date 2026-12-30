<?= $this->extend('layouts/main') ?>
<?php
/**
 * @var array $thietBi
 * @var array $danhMuc
 * @var array $nhaCungCap
 * @var array $filters
 * @var \CodeIgniter\Pager\Pager $pager
 * @var array $device
 * @var bool $isTrash
 * @var int $countTrash
 */

use Config\Pager;

$isAdmin = session()->get('Role') === 'admin';
?>
<?= $this->section('content') ?>


<!-- Tiêu đề trang -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">
      <?= $isTrash ? 'Thiết bị đã xóa' : 'Quản lý thiết bị' ?>
    </h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">

      <!-- Header và bộ lọc -->
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">
            <?= $isTrash ? 'Thùng rác thiết bị' : 'Danh sách thiết bị' ?>
          </h3>

          <div class="card-tools d-flex gap-2">
            <?php if (!$isTrash): ?>

              <?php if ($isAdmin): ?>
                <a href="<?= base_url('thiet-bi/trash') ?>"
                  class="btn btn-secondary btn-sm position-relative">
                  <i class="bi bi-trash3"></i> Thùng rác

                  <?php if ($countTrash > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                      <?= $countTrash ?>
                    </span>
                  <?php endif; ?>
                </a>

                <button type="button"
                  class="btn btn-primary btn-sm"
                  data-bs-toggle="modal"
                  data-bs-target="#createDeviceModal">
                  <i class="bi bi-plus-lg"></i> Thêm thiết bị
                </button>
              <?php endif; ?>

            <?php else: ?>

              <a href="<?= base_url('thiet-bi') ?>"
                class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại danh sách
              </a>

            <?php endif; ?>
          </div>
        </div>
        <?php if (!$isTrash): ?>
          <!-- Bộ lọc -->
          <div class="card mb-3 mt-3">
            <div class="card-body">

              <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">
                  <i class="bi bi-funnel me-2"></i>
                  Tìm kiếm và lọc thiết bị
                </h5>

                <a href="<?= base_url('thiet-bi') ?>"
                  id="clearDeviceFilters"
                  class="text-decoration-none small">
                  Xóa bộ lọc
                </a>
              </div>

              <form id="filterDeviceForm" action="<?= base_url('thiet-bi') ?>" method="GET">
                <div class="row g-2 align-items-end">

                  <div class="col-xl-3 col-md-6">
                    <label for="keyword" class="form-label">Từ khóa</label>
                    <input type="text"
                      class="form-control"
                      id="keyword"
                      name="keyword"
                      value="<?= esc($filters['keyword']) ?>"
                      placeholder="Mã, tên, model thiết bị...">
                  </div>

                  <div class="col-xl-2 col-md-6">
                    <label for="category" class="form-label">Danh mục</label>
                    <select class="form-select" id="category" name="category">
                      <option value="">Tất cả danh mục</option>
                      <?php foreach ($danhMuc as $dm): ?>
                        <option value="<?= esc($dm['MaDanhMuc']) ?>"
                          <?= $filters['category'] == $dm['MaDanhMuc'] ? 'selected' : '' ?>>
                          <?= esc($dm['TenDanhMuc']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-xl-2 col-md-6">
                    <label for="status" class="form-label">Trạng thái</label>
                    <select class="form-select" id="status" name="status">
                      <option value="">Tất cả trạng thái</option>
                      <option value="co_san" <?= $filters['status'] === 'co_san' ? 'selected' : '' ?>>Có sẵn</option>
                      <option value="cho_ban_giao" <?= $filters['status'] === 'cho_ban_giao' ? 'selected' : '' ?>>Chờ bàn giao</option>
                      <option value="dang_su_dung" <?= $filters['status'] === 'dang_su_dung' ? 'selected' : '' ?>>Đang sử dụng</option>
                      <option value="hong" <?= $filters['status'] === 'hong' ? 'selected' : '' ?>>Hỏng</option>
                      <option value="bao_tri" <?= $filters['status'] === 'bao_tri' ? 'selected' : '' ?>>Bảo trì</option>
                      <option value="mat" <?= $filters['status'] === 'mat' ? 'selected' : '' ?>>Đã mất</option>
                    </select>
                  </div>

                  <div class="col-xl-2 col-md-6">
                    <label for="supplier" class="form-label">Nhà cung cấp</label>
                    <select class="form-select" id="supplier" name="supplier">
                      <option value="">Tất cả nhà cung cấp</option>
                      <?php foreach ($nhaCungCap as $ncc): ?>
                        <option value="<?= esc($ncc['MaNCC']) ?>"
                          <?= $filters['supplier'] == $ncc['MaNCC'] ? 'selected' : ''  ?>>
                          <?= esc($ncc['TenNCC']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-xl-2 col-md-6">
                    <label for="brand" class="form-label">Thương hiệu</label>
                    <input type="text"
                      class="form-control"
                      id="brand"
                      name="brand"
                      value="<?= esc($filters['brand']) ?>"
                      placeholder="Nhập thương hiệu">
                  </div>

                  <!-- <div class="col-xl-1 col-md-6">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                    <span class="d-xl-none ms-1">Tìm</span>
                  </button>
                </div> -->

                </div>
              </form>
            </div>
          </div>
        <?php endif; ?>
      </div>

      <!-- Bảng thiết bị -->
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>STT</th>
              <th>Hình ảnh</th>
              <th>Mã thiết bị</th>
              <th>Tên thiết bị</th>
              <th>Danh mục</th>
              <th>Thương hiệu</th>
              <th>Nhà cung cấp</th>
              <th>Ngày mua</th>
              <th>Trạng thái</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody id="deviceTableBody">

          </tbody>
        </table>

        <!-- Phân trang -->
        <div id="devicePagination">
          <?php if ($pager !== null && $pager->getPageCount() >= 1): ?>
            <?= $pager->only(['page'])
              ->setPath($isTrash ? 'thiet-bi/trash' : 'thiet-bi')
              ->links('default', 'bootstrap_custom') ?>
          <?php endif ?>
        </div>
        <!-- Modal thêm thiết bị -->
        <div class="modal fade" id="createDeviceModal" tabindex="-1"
          aria-labelledby="createDeviceModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="createDeviceModalLabel">Thêm Thiết Bị Mới</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('thiet_bi/modals/create') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                  data-bs-dismiss="modal">Đóng</button>
                <button type="submit" form="createDeviceForm" class="btn btn-primary">
                  <i class="bi bi-plus-lg me-1"></i>Thêm Thiết Bị</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal xem chi tiết -->
        <div class="modal fade" id="detailDeviceModal" tabindex="-1"
          aria-labelledby="detailDeviceModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="detailDeviceModalLabel">
                  Thông Tin Thiết Bị
                </h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('thiet_bi/modals/detail') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                  data-bs-dismiss="modal">Đóng</button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal sửa thiết bị -->
        <div class="modal fade" id="editDeviceModal" tabindex="-1"
          aria-labelledby="editDeviceModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="editDeviceModalLabel">
                  Sửa Thông Tin Thiết Bị
                </h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                <?= $this->include('thiet_bi/modals/edit') ?>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                  data-bs-dismiss="modal">Đóng</button>
                <button type="button"
                  class="btn btn-primary"
                  data-bs-toggle="modal"
                  data-bs-target="#confirmEditDeviceModal">
                  Lưu thay đổi
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal xác nhận cập nhật thiết bị -->
        <div class="modal fade" id="confirmEditDeviceModal"
          tabindex="-1" aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác nhận cập nhật</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <div class="modal-body">
                Bạn có chắc chắn muốn cập nhật thông tin thiết bị này không?
              </div>

              <div class="modal-footer">
                <button type="button"
                  class="btn btn-secondary"
                  data-bs-dismiss="modal">
                  Hủy
                </button>

                <button type="submit"
                  form="editDeviceForm"
                  class="btn btn-primary">
                  Xác nhận cập nhật
                </button>
              </div>

            </div>
          </div>
        </div>
        <!-- Modal xóa thiết bị -->
        <div class="modal fade" tabindex="-1" id="deleteDeviceModal" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác Nhận Xóa</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body">
                Bạn có chắc chắn muốn xóa thiết bị
                <strong id="deleteDeviceName"></strong> không?
                <p class="text-muted small mb-0 mt-2">
                  Thiết bị sẽ được chuyển vào trạng thái đã xóa.
                </p>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                  data-bs-dismiss="modal">
                  Hủy
                </button>

                <form id="deleteDeviceForm" action="" method="POST" data-url="<?= base_url('thiet-bi/delete') ?>">

                  <?= csrf_field() ?>

                  <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1"></i>
                    Xác nhận xóa
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal xác nhận thao tác Thùng rác -->
        <div class="modal fade" id="deviceTrashActionModal" tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

              <div class="modal-header">
                <h5 class="modal-title">Xác nhận thao tác</h5>
                <button type="button" class="btn-close"
                  data-bs-dismiss="modal"></button>
              </div>

              <form method="POST" id="deviceTrashActionForm">
                <?= csrf_field() ?>

                <div class="modal-body">
                  <span id="deviceTrashActionMessage"></span>
                </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    Hủy
                  </button>

                  <button type="submit" class="btn btn-danger"
                    id="deviceTrashActionButton">
                    Xác nhận
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
        <script>
          window.devicePage = {
            baseUrl: "<?= base_url() ?>",
            isAdmin: <?= session()->get('Role') === 'admin' ? 'true' : 'false' ?>,
            isTrash: <?= $isTrash ? 'true' : 'false' ?>,

            openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
            openDetail: <?= !empty($device) ? 'true' : 'false' ?>,
            openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>,

            filterUrl: "<?= base_url('thiet-bi/filter') ?>",
            detailUrl: "<?= base_url('thiet-bi/detail') ?>",
            editUrl: "<?= base_url('thiet-bi/edit') ?>",

            csrfName: "<?= csrf_token() ?>",
            csrfHash: "<?= csrf_hash() ?>"
          };
        </script>
        <script src="<?= base_url('assets/js/devices.js') ?>"></script>
        <?= $this->endSection() ?>