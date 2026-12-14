<?= $this->extend('layouts/main') ?>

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
                  <td><?= $index + 1 ?></td>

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
                    <button type="button"
                      class="btn btn-info btn-sm"
                      title="Xem chi tiết"
                      data-bs-toggle="modal"
                      data-bs-target="#detailMaintenanceModal">
                      <i class="bi bi-eye"></i>
                    </button>

                    <button type="button"
                      class="btn btn-warning btn-sm"
                      title="Chỉnh sửa"
                      data-bs-toggle="modal"
                      data-bs-target="#editMaintenanceModal">
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <button type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteMaintenanceModal">
                      <i class="bi bi-trash"></i>
                    </button>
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
        <nav aria-label="Page Navigation">
          <ul class="pagination justify-content-end mt-4">
            <li class="page-item disabled">
              <a class="page-link" href="#">Previous</a>
            </li>
            <li class="page-item active">
              <a class="page-link" href="#">1</a>
            </li>
            <li class="page-item disabled">
              <a class="page-link" href="#">Next</a>
            </li>
          </ul>
        </nav>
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
        <form id="createMaintenanceForm">
          <div class="mb-3">
            <label class="form-label">Thiết bị</label>
            <select class="form-select">
              <option value="">-- Chọn thiết bị --</option>
            </select>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Người báo hỏng</label>
              <select class="form-select">
                <option value="">-- Chọn nhân viên --</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Người xử lý</label>
              <select class="form-select">
                <option value="">-- Chọn kỹ thuật viên --</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Loại bảo trì</label>
              <select class="form-select">
                <option value="sua_chua">Sửa chữa</option>
                <option value="bao_duong">Bảo dưỡng</option>
              </select>
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Ngày bảo trì</label>
              <input type="date" class="form-control">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Ngày hoàn thành</label>
            <input type="date" class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">Nội dung bảo trì</label>
            <textarea class="form-control" rows="3"
              placeholder="Nhập nội dung bảo trì"></textarea>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Chi phí</label>
              <input type="number" class="form-control"
                min="0" placeholder="Nhập chi phí">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Trạng thái</label>
              <select class="form-select">
                <option value="cho_xu_ly">Chờ xử lý</option>
                <option value="dang_xu_ly">Đang xử lý</option>
                <option value="hoan_thanh">Hoàn thành</option>
                <option value="da_huy">Đã hủy</option>
              </select>
            </div>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">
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
        <p class="text-muted mb-0">
          Thông tin chi tiết sẽ được tích hợp khi kết nối dữ liệu.
        </p>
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
        <p class="text-muted mb-0">
          Form chỉnh sửa sẽ được tích hợp ở bước xử lý dữ liệu.
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">
          Lưu thay đổi
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Xóa -->
<div class="modal fade" id="deleteMaintenanceModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Bạn có chắc chắn muốn xóa phiếu bảo trì này không?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-danger">Xóa</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>