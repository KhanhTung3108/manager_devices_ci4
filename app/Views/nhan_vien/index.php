<?= $this->extend('layouts/main') ?>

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
                    <button type="button"
                      class="btn btn-info btn-sm"
                      title="Xem chi tiết"
                      data-bs-toggle="modal"
                      data-bs-target="#detailEmployeesModal">
                      <i class="bi bi-eye"></i>
                    </button>

                    <button type="button"
                      class="btn btn-warning btn-sm"
                      title="Chỉnh sửa"
                      data-bs-toggle="modal"
                      data-bs-target="#editEmployeesModal">
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <button type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteEmployeesModal">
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

<!-- Modal Thêm nhân viên -->
<div class="modal fade" id="createEmployeesModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thêm nhân viên mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="createEmployeesForm">
          <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" class="form-control" placeholder="Nhập họ tên">
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Nhập email">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Số điện thoại</label>
              <input type="text" class="form-control" placeholder="Nhập số điện thoại">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Chức vụ</label>
            <input type="text" class="form-control" placeholder="Nhập chức vụ">
          </div>

          <div class="mb-3">
            <label class="form-label">Trạng thái</label>
            <select class="form-select">
              <option value="dang_lam">Đang làm</option>
              <option value="da_nghi">Đã nghỉ</option>
            </select>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Thêm nhân viên</button>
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
        <p class="text-muted mb-0">
          Thông tin chi tiết sẽ được tích hợp ở bước xử lý dữ liệu.
        </p>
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
        <p class="text-muted mb-0">
          Form chỉnh sửa sẽ được tích hợp ở bước xử lý dữ liệu.
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Lưu thay đổi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Xóa -->
<div class="modal fade" id="deleteEmployeesModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Bạn có chắc chắn muốn xóa nhân viên này không?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-danger">Xóa</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>