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

    <!-- Card quản lý danh mục -->
    <div class="card">

      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
          <h3 class="card-title mb-0">Quản lý danh mục</h3>

          <div class="card-tools">
            <button
              type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createCategoryModal">
              <i class="bi bi-plus-lg"></i>
              Thêm danh mục
            </button>
          </div>
        </div>
      </div>

      <!-- Bảng danh mục -->
      <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>STT</th>
              <th>Mã danh mục</th>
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
                  <td><?= $index + 1 ?></td>

                  <td>
                    <?= esc($item['MaDanhMuc']) ?>
                  </td>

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
                    <!-- Xem -->
                    <button
                      type="button"
                      class="btn btn-info btn-sm"
                      title="Xem chi tiết"
                      data-bs-toggle="modal"
                      data-bs-target="#detailCategoryModal">
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Sửa -->
                    <button
                      type="button"
                      class="btn btn-warning btn-sm"
                      title="Chỉnh sửa"
                      data-bs-toggle="modal"
                      data-bs-target="#editCategoryModal">
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Xóa -->
                    <button
                      type="button"
                      class="btn btn-danger btn-sm"
                      title="Xóa"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteCategoryModal"
                      data-id="<?= esc($item['MaDanhMuc']) ?>"
                      data-name="<?= esc($item['TenDanhMuc']) ?>">
                      <i class="bi bi-trash"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach ?>

            <?php else: ?>

              <tr>
                <td colspan="6" class="text-center text-muted py-4">
                  Chưa có dữ liệu danh mục.
                </td>
              </tr>

            <?php endif ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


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
        <form id="createCategoryForm">

          <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" class="form-control"
              placeholder="Nhập tên danh mục">
          </div>

          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" rows="3"
              placeholder="Nhập mô tả danh mục"></textarea>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button type="button" class="btn btn-primary">
          Thêm danh mục
        </button>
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
        <div class="mb-3">
          <label class="form-label">Mã danh mục</label>
          <input type="text" class="form-control" readonly>
        </div>

        <div class="mb-3">
          <label class="form-label">Tên danh mục</label>
          <input type="text" class="form-control" readonly>
        </div>

        <div class="mb-3">
          <label class="form-label">Mô tả</label>
          <textarea class="form-control" rows="3" readonly></textarea>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>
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
        <form id="editCategoryForm">

          <div class="mb-3">
            <label class="form-label">Mã danh mục</label>
            <input type="text" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Tên danh mục</label>
            <input type="text" class="form-control"
              placeholder="Nhập tên danh mục">
          </div>

          <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" rows="3"
              placeholder="Nhập mô tả danh mục"></textarea>
          </div>

        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button type="button" class="btn btn-primary">
          Lưu thay đổi
        </button>
      </div>

    </div>
  </div>
</div>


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

      <div class="modal-body">
        Bạn có chắc chắn muốn xóa danh mục
        <strong id="deleteCategoryName"></strong> không?
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary"
          data-bs-dismiss="modal">
          Hủy
        </button>

        <button type="button" class="btn btn-danger">
          Xóa
        </button>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>