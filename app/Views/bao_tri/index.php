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
    <h3 class="mb-0">Danh sách bảo trì</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý bảo trì thiết bị</h3>

          <div class="card-tools">
            <button type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createMaintenanceModal">
              <i class="bi bi-plus-lg"></i> Thêm phiếu bảo trì
            </button>
          </div>
        </div>
      </div>

      <!-- Bảng danh sách bảo trì -->
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Mã tài sản</th>
              <th>Tên thiết bị</th>
              <th>Người báo hỏng</th>
              <th>Người xử lý</th>
              <th>Loại bảo trì</th>
              <th>Ngày bảo trì</th>
              <th>Ngày hoàn thành</th>
              <th>Chi phí</th>
              <th>Trạng thái</th>
              <th>Thao tác</th>
            </tr>
          </thead>

          <tbody>
            <?php if (!empty($baoTri)): ?>
              <?php foreach ($baoTri as $index => $item): ?>
                <tr>
                  <td><?= ($pager->getCurrentPage() - 1) * 10 + $index + 1 ?></td>

                  <td><?= esc($item['MaTaiSan'] ?? '') ?></td>

                  <td><?= esc($item['TenThietBi'] ?? '') ?></td>

                  <td>
                    <?= esc($item['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>
                  </td>

                  <td>
                    <?= esc($item['TenNguoiXuLy'] ?? 'Chưa phân công') ?>
                  </td>

                  <td>
                    <?= ($item['LoaiBaoTri'] ?? '') === 'sua_chua'
                      ? 'Sửa chữa'
                      : 'Bảo dưỡng' ?>
                  </td>

                  <td>
                    <?= !empty($item['NgayBaoTri'])
                      ? date('d/m/Y', strtotime($item['NgayBaoTri']))
                      : '' ?>
                  </td>

                  <td>
                    <?= !empty($item['NgayHoanThanh'])
                      ? date('d/m/Y', strtotime($item['NgayHoanThanh']))
                      : 'Chưa hoàn thành' ?>
                  </td>

                  <td>
                    <?= number_format((float)($item['ChiPhi'] ?? 0), 0, ',', '.') ?> đ
                  </td>

                  <td>
                    <?php
                    $trangThai = [
                      'cho_xu_ly' => ['Chờ xử lý', 'warning'],
                      'dang_xu_ly' => ['Đang xử lý', 'primary'],
                      'hoan_thanh' => ['Hoàn thành', 'success'],
                      'da_huy' => ['Đã hủy', 'danger'],
                    ];

                    $status = $trangThai[$item['TrangThai'] ?? ''] ?? [
                      'Không xác định',
                      'secondary'
                    ];
                    ?>

                    <span class="badge text-bg-<?= $status[1] ?>">
                      <?= $status[0] ?>
                    </span>
                  </td>

                  <td class="text-nowrap">
                    <a href="<?= base_url('bao-tri/detail/' . $item['MaBaoTri']) ?>"
                      class="btn btn-sm btn-info"
                      title="Xem chi tiết">
                      <i class="bi bi-eye"></i>
                    </a>
                    <?php if (($item['TrangThai'] ?? '') === 'cho_xu_ly'): ?>
                      <!-- Sửa -->
                      <form action="<?= base_url('bao-tri/edit') ?>" method="POST" class="d-inline">

                        <input
                          type="hidden"
                          name="MaBaoTri"
                          value="<?= esc($item['MaBaoTri']) ?>">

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
                        data-bs-target="#deleteMaintenanceModal"
                        data-id="<?= esc($item['MaBaoTri']) ?>"
                        data-name="<?= esc($item['MaBaoTri']) ?>">
                        <i class="bi bi-trash"></i>
                      </button>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach ?>
            <?php else: ?>
              <tr>
                <td colspan="11" class="text-center text-muted py-4">
                  Chưa có dữ liệu bảo trì.
                </td>
              </tr>
            <?php endif ?>
          </tbody>
        </table>

        <!-- Phân trang giao diện -->
        <?php if ($pager->getPageCount() >= 1): ?>
          <?= $pager->only(['page'])->setPath('bao-tri')->links('default', 'bootstrap_custom') ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<!-- Modal Thêm -->
<div class="modal fade" id="createMaintenanceModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thêm phiếu bảo trì mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/create') ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="submit" form="createMaintenanceForm" class="btn btn-primary">
          Thêm phiếu bảo trì
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Xem -->
<div class="modal fade" id="detailMaintenanceModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thông tin phiếu bảo trì</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/detail') ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Sửa -->
<div class="modal fade" id="editMaintenanceModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Sửa thông tin bảo trì</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/edit') ?>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="submit" form="editMaintenanceForm" class="btn btn-primary">Lưu thay đổi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Xóa -->
<div class="modal fade" id="deleteMaintenanceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận hủy</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" id="deleteMaintenanceForm" data-url="<?= base_url('bao-tri/delete') ?>">
        <?= csrf_field() ?>

        <div class="modal-body">
          Bạn có chắc chắn muốn hủy phiếu bảo trì này không ?
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary"
            data-bs-dismiss="modal">
            Hủy
          </button>

          <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash me-1"></i> Hủy
          </button>
        </div>
      </form>
    </div>
  </div>
  <script>
    window.maintenancePage = {
      openCreate: <?= session()->getFlashdata('showCreateModal') ? 'true' : 'false' ?>,
      openDetail: <?= !empty($chiTietBaoTri) ? 'true' : 'false' ?>,
      openEdit: <?= !empty($showEditModal) ? 'true' : 'false' ?>
    };
  </script>
  <script src="<?= base_url('assets/js/maintenance.js') ?>"></script>
  <?= $this->endSection() ?>