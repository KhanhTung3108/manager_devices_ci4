<?= $this->extend('layouts/main') ?>
<?php
/**
 * @var array $thietBi
 * @var array $danhMuc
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

    <div class="card">

      <!-- Header và bộ lọc -->
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý thiết bị</h3>

          <div class="card-tools">
            <button type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createDeviceModal">
              <i class="bi bi-plus-lg"></i> Thêm thiết bị
            </button>
          </div>
        </div>

        <!-- Bộ lọc -->
        <div class="card mb-3 mt-3">
          <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">
                <i class="bi bi-funnel me-2"></i>
                Tìm kiếm và lọc thiết bị
              </h5>

              <a href="<?= base_url('thiet-bi') ?>"
                class="text-decoration-none small">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Xóa bộ lọc
              </a>
            </div>

            <form action="<?= base_url('thiet-bi') ?>" method="GET">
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
                    <option value="bao_tri" <?= $filters['status'] === 'bao_tri' ? 'selected' : '' ?>>Bảo trì</option>
                    <option value="hong" <?= $filters['status'] === 'hong' ? 'selected' : '' ?>>Hỏng</option>
                    <option value="da_thanh_ly" <?= $filters['status'] === 'da_thanh_ly' ? 'selected' : '' ?>>Đã thanh lý</option>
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

                <div class="col-xl-1 col-md-6">
                  <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i>
                    <span class="d-xl-none ms-1">Tìm</span>
                  </button>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Bảng thiết bị -->
      <div class="card-body table-responsive">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>STT</th>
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

          <tbody>
            <?php if (!empty($thietBi)): ?>

              <?php foreach ($thietBi as $index => $tb): ?>

                <tr>
                  <td><?= $index + 1 ?></td>

                  <td><?= esc($tb['MaTaiSan']) ?></td>

                  <td><?= esc($tb['TenThietBi']) ?></td>

                  <td><?= esc($tb['TenDanhMuc']) ?></td>

                  <td><?= esc($tb['ThuongHieu'] ?? '') ?></td>

                  <td><?= esc($tb['TenNCC'] ?? 'Chưa có') ?></td>

                  <td>
                    <?= !empty($tb['NgayMua']) ? date('d/m/Y', strtotime($tb['NgayMua'])) : 'Chưa cập nhật' ?>
                  </td>

                  <td>
                    <?php
                    $trangThai = [
                      'co_san'       => ['Có sẵn', 'success'],
                      'bao_tri'      => ['Bảo trì', 'warning'],
                      'hong'         => ['Hỏng', 'danger'],
                      'da_thanh_ly'  => ['Đã thanh lý', 'secondary'],
                    ];

                    $status = $trangThai[$tb['TrangThai']] ?? ['Không xác định', 'secondary']; ?>

                    <span class="badge text-bg-<?= $status[1] ?>">
                      <?= $status[0] ?>
                    </span>
                  </td>

                  <td>
                    <a href="<?= base_url('thiet-bi/detail/' . $tb['MaTB']) ?>"
                      class="btn btn-info btn-sm"
                      title="Xem chi tiết">
                      <i class="bi bi-eye"></i>
                    </a>

                    <form action="<?= base_url('thiet-bi/edit') ?>" method="POST" class="d-inline">
                      <?= csrf_field() ?>

                      <input type="hidden" name="MaTB" value="<?= $tb['MaTB'] ?>">

                      <button type="submit" class="btn btn-warning btn-sm" title="Chỉnh sửa">
                        <i class="bi bi-pencil-square"></i>
                      </button>
                    </form>

                    <button type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteDeviceModal"
                      data-id="<?= esc($tb['MaTB']) ?>"
                      data-name="<?= esc($tb['TenThietBi']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>

              <?php endforeach; ?>

            <?php else: ?>

              <tr>
                <td colspan="9" class="text-center text-muted py-4">
                  Chưa có dữ liệu thiết bị
                </td>
              </tr>

            <?php endif; ?>
          </tbody>
        </table>

        <!-- Phân trang -->
        <?php if ($pager->getPageCount() > 1): ?>
          <?= $pager->only(['page'])->setPath('thiet-bi')->links('default', 'bootstrap_custom') ?>
        <?php endif; ?>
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
                <button type="submit" form="editDeviceForm" class="btn btn-primary">Lưu thay đổi</button>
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

        <script>
          window.devicePage = {
            openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
            openDetail: <?= !empty($device) ? 'true' : 'false' ?>,
            openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>
          };
        </script>
        <script src="<?= base_url('assets/js/devices.js') ?>"></script>
        <?= $this->endSection() ?>