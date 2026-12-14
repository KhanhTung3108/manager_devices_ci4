<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Tiêu đề trang -->
<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Danh mục nhà cung cấp</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">
      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý nhà cung cấp</h3>

          <div class="card-tools">
            <button type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createSupplierModal">
              <i class="bi bi-plus-lg"></i> Thêm nhà cung cấp
            </button>
          </div>
        </div>
      </div>

      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Mã nhà cung cấp</th>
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
                  <td><?= $index + 1 ?></td>
                  <td><?= esc($item['MaNCC']) ?></td>
                  <td><?= esc($item['TenNCC']) ?></td>
                  <td><?= esc($item['SDT'] ?? '') ?></td>
                  <td><?= esc($item['Email'] ?? '') ?></td>
                  <td><?= esc($item['DiaChi'] ?? '') ?></td>
                  <td><?= esc($item['MoTa'] ?? '') ?></td>
                  <td><?= esc($item['NgayTao'] ?? '') ?></td>

                  <td class="text-nowrap">
                    <button type="button"
                      class="btn btn-info btn-sm"
                      title="Xem chi tiết"
                      data-bs-toggle="modal"
                      data-bs-target="#detailSupplierModal">
                      <i class="bi bi-eye"></i>
                    </button>

                    <button type="button"
                      class="btn btn-warning btn-sm"
                      title="Chỉnh sửa"
                      data-bs-toggle="modal"
                      data-bs-target="#editSupplierModal">
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <button type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteSupplierModal">
                      <i class="bi bi-trash"></i>
                    </button>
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

        <!-- Phân trang: giao diện tạm thời -->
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

<!-- Modal Thêm nhà cung cấp -->
<div class="modal fade" id="createSupplierModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Thêm nhà cung cấp mới</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="createSupplierForm">
          <div class="mb-3">
            <label class="form-label">Tên nhà cung cấp</label>
            <input type="text" class="form-control" placeholder="Nhập tên nhà cung cấp">
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Số điện thoại</label>
              <input type="text" class="form-control" placeholder="Nhập số điện thoại">
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" placeholder="Nhập email">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Địa chỉ</label>
            <input type="text" class="form-control" placeholder="Nhập địa chỉ">
          </div>

          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" rows="3" placeholder="Nhập mô tả"></textarea>
          </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Thêm nhà cung cấp</button>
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
        <p class="text-muted mb-0">Thông tin chi tiết sẽ được tích hợp ở bước xử lý dữ liệu.</p>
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
        <p class="text-muted mb-0">Form chỉnh sửa sẽ được tích hợp ở bước xử lý dữ liệu.</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Lưu thay đổi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Xóa -->
<div class="modal fade" id="deleteSupplierModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác nhận xóa</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Bạn có chắc chắn muốn xóa nhà cung cấp này không?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-danger">Xóa</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>