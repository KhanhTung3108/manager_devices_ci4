<?= $this->extend('layouts/main') ?>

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
                    placeholder="Mã, tên, model thiết bị...">
                </div>

                <div class="col-xl-2 col-md-6">
                  <label for="category" class="form-label">Danh mục</label>
                  <select class="form-select" id="category" name="category">
                    <option value="">Tất cả danh mục</option>
                    <option value="">Danh mục mẫu</option>
                  </select>
                </div>

                <div class="col-xl-2 col-md-6">
                  <label for="status" class="form-label">Trạng thái</label>
                  <select class="form-select" id="status" name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="co_san">Có sẵn</option>
                    <option value="dang_muon">Đang mượn</option>
                    <option value="bao_tri">Bảo trì</option>
                    <option value="hong">Hỏng</option>
                    <option value="da_thanh_ly">Đã thanh lý</option>
                  </select>
                </div>

                <div class="col-xl-2 col-md-6">
                  <label for="supplier" class="form-label">Nhà cung cấp</label>
                  <select class="form-select" id="supplier" name="supplier">
                    <option value="">Tất cả nhà cung cấp</option>
                  </select>
                </div>

                <div class="col-xl-2 col-md-6">
                  <label for="brand" class="form-label">Thương hiệu</label>
                  <input type="text"
                    class="form-control"
                    id="brand"
                    name="brand"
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
            <tr>
              <td colspan="9" class="text-center text-muted py-4">
                Chưa có dữ liệu thiết bị
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Phân trang -->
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
        <!-- Form thêm thiết bị sẽ chuyển sang sau -->
        Nội dung form thêm thiết bị
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Thêm Thiết Bị</button>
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
        Nội dung chi tiết thiết bị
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
        Nội dung form sửa thiết bị
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary">Lưu thay đổi</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal xóa thiết bị -->
<div class="modal fade" tabindex="-1" id="deleteDeviceModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Xác Nhận Xóa</h5>
        <button type="button" class="btn-close"
          data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        Bạn có chắc chắn muốn xóa thiết bị
        <strong></strong> không?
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