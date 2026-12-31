<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="app-content-header">
  <div class="container-fluid">
    <h3 class="mb-0">Quản lý cấp phát thiết bị</h3>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <div class="card">

      <div class="card-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

          <h3 class="card-title mb-0">
            Danh sách phiếu cấp phát
          </h3>

          <div class="card-tools d-flex gap-2">
            
            <button type="button"
              id="btnExportWord"
              data-url="<?= base_url('cap-phat/export-excel') ?>"
              class="btn btn-primary btn-sm">
              <i class="bi bi-file-earmark-word me-1"></i>
              Xuất Word
            </button>

            <button type="button"
              id="btnExportExcel"
              data-url="<?= base_url('cap-phat/export-excel') ?>"
              class="btn btn-success btn-sm">
              <i class="bi bi-file-earmark-excel me-1"></i>
              Xuất Excel
            </button>

            <button type="button"
              class="btn btn-primary btn-sm"
              data-bs-toggle="modal"
              data-bs-target="#createCapPhatModal">
              <i class="bi bi-plus-lg me-1"></i>
              Thêm phiếu cấp phát
            </button>
          </div>

        </div>
      </div>

      <div class="card-body">

        <!-- Bộ lọc AJAX -->
        <form id="filterCapPhatForm">
          <div class="row g-2 mb-3">

            <div class="col-md-5">
              <input type="text"
                id="keyword"
                name="keyword"
                class="form-control form-control-sm"
                placeholder="Tìm mã phiếu, tên nhân viên...">
            </div>

            <div class="col-md-3">
              <select id="trangThai"
                name="trangThai"
                class="form-select form-select-sm">

                <option value="">Tất cả trạng thái</option>
                <option value="cho_ban_giao">Chờ bàn giao</option>
                <option value="dang_su_dung">Đang sử dụng</option>
                <option value="thu_hoi_mot_phan">Thu hồi một phần</option>
                <option value="da_thu_hoi">Đã thu hồi</option>
                <option value="da_huy">Đã hủy</option>

              </select>
            </div>

            <div class="col-md-auto">
              <button type="button"
                id="btnResetFilter"
                class="btn btn-secondary btn-sm"
                title="Đặt lại bộ lọc">
                <i class="bi bi-arrow-counterclockwise"></i>
              </button>
            </div>

          </div>
        </form>

        <!-- Bảng dữ liệu -->
        <div class="table-responsive">

          <table class="table table-hover align-middle">

            <thead>
              <tr>
                <th>STT</th>
                <th>Mã phiếu</th>
                <th>Nhân viên nhận</th>
                <th>Ngày cấp phát</th>
                <th>Số thiết bị</th>
                <th>Người cấp phát</th>
                <th>Trạng thái</th>
                <th class="text-center">Thao tác</th>
              </tr>
            </thead>

            <tbody id="capPhatTableBody">
              <tr>
                <td colspan="8"
                  class="text-center text-muted py-4">
                  Đang tải dữ liệu...
                </td>
              </tr>
            </tbody>

          </table>

        </div>

        <!-- Phân trang AJAX -->
        <div id="capPhatPagination"
          class="d-flex justify-content-end mt-3">
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal thêm phiếu -->
<div class="modal fade" id="createCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Thêm phiếu cấp phát</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('cap_phat/modals/create') ?>
      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button type="submit"
          form="createCapPhatForm"
          class="btn btn-primary">
          <i class="bi bi-plus-lg me-1"></i>
          Tạo phiếu
        </button>
      </div>

    </div>
  </div>
</div>

<!-- Modal chi tiết -->
<div class="modal fade" id="detailCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Chi tiết phiếu cấp phát</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('cap_phat/modals/detail') ?>
      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>
      </div>

    </div>
  </div>
</div>

<!-- Modal chỉnh sửa -->
<div class="modal fade" id="editCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Chỉnh sửa phiếu cấp phát</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('cap_phat/modals/edit') ?>
      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button type="button"
          class="btn btn-primary"
          id="btnConfirmEdit">
          Lưu thay đổi
        </button>
      </div>

    </div>
  </div>
</div>
<!-- Modal xác nhận cập nhật -->
<div class="modal fade" id="confirmEditCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          Xác nhận cập nhật
        </h5>

        <button type="button"
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <div class="modal-body text-center">
        <i class="bi bi-question-circle text-warning fs-1"></i>

        <p class="mt-3 mb-1">
          Bạn có chắc chắn muốn cập nhật phiếu cấp phát này không?
        </p>

        <small class="text-muted">
          Những thay đổi về nhân viên và thiết bị sẽ được lưu vào hệ thống.
        </small>
      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Hủy
        </button>

        <button type="button"
          class="btn btn-primary"
          id="btnSubmitEdit">
          <i class="bi bi-check-lg me-1"></i>
          Xác nhận
        </button>
      </div>

    </div>
  </div>
</div>
<!-- Modal bàn giao -->
<div class="modal fade" id="banGiaoCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Xác nhận bàn giao thiết bị</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('cap_phat/modals/ban_giao') ?>
      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button type="button"
          class="btn btn-success"
          id="btnConfirmBanGiao">
          <i class="bi bi-check-lg me-1"></i>
          Xác nhận bàn giao
        </button>
      </div>

    </div>
  </div>
</div>

<!-- Modal xác nhận bàn giao lần 2 -->
<div class="modal fade" id="confirmBanGiaoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Xác nhận lần cuối</h5>
        <button type="button"
          class="btn-close"
          data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">

        <i class="bi bi-exclamation-circle text-warning"
          style="font-size: 3rem;"></i>

        <p class="mt-3 mb-2">
          Anh/chị có chắc chắn muốn thực hiện bàn giao
          phiếu cấp phát:
        </p>

        <h5 class="fw-bold text-primary"
          id="confirmBanGiaoMaPhieu">---</h5>

        <p class="text-muted small mb-0">
          Sau khi xác nhận, thiết bị sẽ chuyển sang trạng thái
          <strong>Đang sử dụng</strong>.
        </p>

      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Hủy
        </button>

        <button type="button"
          class="btn btn-success"
          id="btnSubmitBanGiao">
          <i class="bi bi-check-lg me-1"></i>
          Đồng ý bàn giao
        </button>
      </div>

    </div>
  </div>
</div>

<!-- Modal thu hồi thiết bị -->
<div class="modal fade" id="thuHoiCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-arrow-return-left me-2"></i>
          Thu hồi thiết bị
        </h5>

        <button type="button"
          class="btn-close"
          data-bs-dismiss="modal"></button>
      </div>

      <?= $this->include('cap_phat/modals/thu_hoi') ?>

    </div>
  </div>
</div>
<!-- Modal xác nhận thu hồi -->
<div class="modal fade" id="xacNhanThuHoiModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-exclamation-circle me-2"></i>
          Xác nhận thu hồi thiết bị
        </h5>

        <button type="button"
          class="btn-close"
          data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="text-center mb-3">
          <i class="bi bi-question-circle text-warning"
            style="font-size: 3rem;"></i>
        </div>

        <p class="text-center mb-3">
          Anh có chắc chắn muốn thực hiện thu hồi
          các thiết bị đã chọn?
        </p>

        <div class="alert alert-info mb-0">
          <div class="d-flex justify-content-between mb-2">
            <span>Số thiết bị được chọn:</span>
            <strong id="xacNhanSoLuong">0</strong>
          </div>

          <div class="d-flex justify-content-between mb-2">
            <span>Đã thu hồi:</span>
            <strong class="text-success" id="xacNhanDaThuHoi">0</strong>
          </div>

          <div class="d-flex justify-content-between">
            <span>Bị mất:</span>
            <strong class="text-danger" id="xacNhanBiMat">0</strong>
          </div>
        </div>

        <p class="text-muted small mt-3 mb-0">
          Vui lòng kiểm tra kỹ thông tin trước khi xác nhận.
          Thao tác này sẽ cập nhật trạng thái thiết bị và phiếu cấp phát.
        </p>

      </div>

      <div class="modal-footer">
        <button type="button"
          class="btn btn-secondary"
          data-bs-dismiss="modal">
          Quay lại
        </button>

        <button type="button"
          class="btn btn-primary"
          id="btnXacNhanThuHoi">
          <i class="bi bi-check-circle me-1"></i>
          Đồng ý thu hồi
        </button>
      </div>

    </div>
  </div>
</div>
<!-- Modal hủy phiếu -->
<div class="modal fade" id="huyCapPhatModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Xác nhận hủy phiếu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <?= $this->include('cap_phat/modals/huy') ?>

    </div>
  </div>
</div>

<!-- Cấu hình JavaScript -->
<script>
  window.capPhatPage = {
    filterUrl: "<?= site_url('cap-phat/filter') ?>",
    detailUrl: "<?= site_url('cap-phat/detail') ?>",
    editUrl: "<?= site_url('cap-phat/edit') ?>",
    updateUrl: "<?= site_url('cap-phat/update') ?>",
    banGiaoUrl: "<?= site_url('cap-phat/ban-giao') ?>",
    huyUrl: "<?= site_url('cap-phat/huy') ?>",
    getDataThuHoiUrl: "<?= site_url('cap-phat/thu-hoi') ?>",
    thuHoiUrl: "<?= site_url('cap-phat/thu-hoi') ?>"
  };
</script>

<script src="<?= base_url('assets/js/cap-phat.js') ?>"></script>

<?= $this->endSection() ?>