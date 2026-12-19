<?= $this->extend('layouts/main') ?>
<?php
/**

 * @var array $showCompleteModal

 */


?>
<?= $this->section('content') ?>

<div class="container-fluid">

  <div class="card">

    <div class="card-header">
      <h3 class="card-title fw-bold">
        <i class="bi bi-clipboard-check me-2"></i>
        Xử lý bảo trì
      </h3>
    </div>

    <div class="card-body">

      <!-- Tabs -->
      <ul class="nav nav-tabs mb-3" role="tablist">

        <li class="nav-item" role="presentation">
          <button
            class="nav-link active"
            data-bs-toggle="tab"
            data-bs-target="#choXuLy"
            type="button"
            role="tab">

            Chờ xử lý
            <span class="badge text-bg-warning ms-1">
              <?= count($baoTriChoXuLy ?? []) ?>
            </span>

          </button>
        </li>

        <li class="nav-item" role="presentation">
          <button
            class="nav-link"
            data-bs-toggle="tab"
            data-bs-target="#dangXuLy"
            type="button"
            role="tab">

            Đang xử lý
            <span class="badge text-bg-primary ms-1">
              <?= count($baoTriDangXuLy ?? []) ?>
            </span>

          </button>
        </li>

      </ul>

      <div class="tab-content">

        <!-- TAB CHỜ XỬ LÝ -->
        <div
          class="tab-pane fade show active"
          id="choXuLy"
          role="tabpanel">

          <div class="table-responsive">
            <table class="table table-hover align-middle">

              <thead>
                <tr>
                  <th>STT</th>
                  <th>Mã phiếu</th>
                  <th>Mã tài sản</th>
                  <th>Tên thiết bị</th>
                  <th>Người báo hỏng</th>
                  <th>Người tiếp nhận</th>
                  <th>Loại bảo trì</th>
                  <th>Ngày bảo trì</th>
                  <th class="text-center">Thao tác</th>
                </tr>
              </thead>

              <tbody>

                <?php if (!empty($baoTriChoXuLy)): ?>

                  <?php foreach ($baoTriChoXuLy as $index => $item): ?>

                    <tr>
                      <td><?= $index + 1 ?></td>

                      <td>
                        <strong>#<?= esc($item['MaBaoTri']) ?></strong>
                      </td>

                      <td><?= esc($item['MaTaiSan']) ?></td>

                      <td><?= esc($item['TenThietBi']) ?></td>

                      <td>
                        <?= esc($item['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>
                      </td>

                      <td>
                        <?= esc($item['TenNguoiXuLy'] ?? 'Chưa phân công') ?>
                      </td>

                      <td>
                        <?php if ($item['LoaiBaoTri'] === 'sua_chua'): ?>
                          <span class="badge text-bg-danger">
                            Sửa chữa
                          </span>
                        <?php else: ?>
                          <span class="badge text-bg-info">
                            Bảo dưỡng
                          </span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?= date('d/m/Y', strtotime($item['NgayBaoTri'])) ?>
                      </td>

                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">

                          <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailMaintenanceModal"

                            data-ma="<?= esc($item['MaBaoTri']) ?>"
                            data-mataisan="<?= esc($item['MaTaiSan']) ?>"
                            data-tenthietbi="<?= esc($item['TenThietBi']) ?>"
                            data-loai="<?= esc($item['LoaiBaoTri']) ?>"
                            data-ngay="<?= esc($item['NgayBaoTri']) ?>"
                            data-noidung="<?= esc($item['NoiDung'] ?? '') ?>"
                            data-nguoibao="<?= esc($item['TenNguoiBaoHong'] ?? '') ?>"
                            data-nguoixuly="<?= esc($item['TenNguoiXuLy'] ?? '') ?>"
                            data-trangthai="<?= esc($item['TrangThai']) ?>"
                            data-ngayhoanthanh="<?= esc($item['NgayHoanThanh'] ?? '') ?>"
                            data-chiphi="<?= esc($item['ChiPhi'] ?? '') ?>"
                            data-ketqua="<?= esc($item['KetQua'] ?? '') ?>"

                            title="Chi tiết">

                            <i class="bi bi-eye"></i>
                          </button>

                          <button
                            type="button"
                            class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#receiveMaintenanceModal"
                            data-id="<?= esc($item['MaBaoTri']) ?>"
                            data-technician="<?= esc($item['NguoiXuLy'] ?? '') ?>"
                            data-technician-name="<?= esc($item['TenNguoiXuLy'] ?? '') ?>"
                            title="Tiếp nhận">

                            <i class="bi bi-check-circle"></i>
                          </button>
                          <!-- Hủy -->
                          <button
                            type="button"
                            class="btn btn-sm btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#cancelMaintenanceModal"
                            data-id="<?= esc($item['MaBaoTri']) ?>"
                            title="Hủy phiếu">

                            <i class="bi bi-x-circle"></i>
                          </button>
                        </div>
                      </td>
                    </tr>

                  <?php endforeach; ?>

                <?php else: ?>

                  <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                      Không có phiếu bảo trì đang chờ xử lý.
                    </td>
                  </tr>

                <?php endif; ?>

              </tbody>

            </table>
          </div>

        </div>


        <!-- TAB ĐANG XỬ LÝ -->
        <div
          class="tab-pane fade"
          id="dangXuLy"
          role="tabpanel">

          <div class="table-responsive">
            <table class="table table-hover align-middle">

              <thead>
                <tr>
                  <th>STT</th>
                  <th>Mã phiếu</th>
                  <th>Mã tài sản</th>
                  <th>Tên thiết bị</th>
                  <th>Người báo hỏng</th>
                  <th>Người tiếp nhận</th>
                  <th>Loại bảo trì</th>
                  <th>Ngày bảo trì</th>
                  <th class="text-center">Thao tác</th>
                </tr>
              </thead>

              <tbody>

                <?php if (!empty($baoTriDangXuLy)): ?>

                  <?php foreach ($baoTriDangXuLy as $index => $item): ?>

                    <tr>
                      <td><?= $index + 1 ?></td>

                      <td>
                        <strong>#<?= esc($item['MaBaoTri']) ?></strong>
                      </td>

                      <td><?= esc($item['MaTaiSan']) ?></td>

                      <td><?= esc($item['TenThietBi']) ?></td>

                      <td>
                        <?= esc($item['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>
                      </td>

                      <td>
                        <?= esc($item['TenNguoiXuLy'] ?? 'Chưa phân công') ?>
                      </td>

                      <td>
                        <?php if ($item['LoaiBaoTri'] === 'sua_chua'): ?>
                          <span class="badge text-bg-danger">
                            Sửa chữa
                          </span>
                        <?php else: ?>
                          <span class="badge text-bg-info">
                            Bảo dưỡng
                          </span>
                        <?php endif; ?>
                      </td>

                      <td>
                        <?= date('d/m/Y', strtotime($item['NgayBaoTri'])) ?>
                      </td>

                      <td class="text-center">
                        <div class="d-flex justify-content-center gap-1">

                          <button
                            type="button"
                            class="btn btn-sm btn-info"
                            data-bs-toggle="modal"
                            data-bs-target="#detailMaintenanceModal"

                            data-ma="<?= esc($item['MaBaoTri']) ?>"
                            data-mataisan="<?= esc($item['MaTaiSan']) ?>"
                            data-tenthietbi="<?= esc($item['TenThietBi']) ?>"
                            data-loai="<?= esc($item['LoaiBaoTri']) ?>"
                            data-ngay="<?= esc($item['NgayBaoTri']) ?>"
                            data-noidung="<?= esc($item['NoiDung'] ?? '') ?>"
                            data-nguoibao="<?= esc($item['TenNguoiBaoHong'] ?? '') ?>"
                            data-nguoixuly="<?= esc($item['TenNguoiXuLy'] ?? '') ?>"
                            data-trangthai="<?= esc($item['TrangThai']) ?>"
                            data-ngayhoanthanh="<?= esc($item['NgayHoanThanh'] ?? '') ?>"
                            data-chiphi="<?= esc($item['ChiPhi'] ?? '') ?>"
                            data-ketqua="<?= esc($item['KetQua'] ?? '') ?>"

                            title="Chi tiết">

                            <i class="bi bi-eye"></i>
                          </button>

                          <button
                            type="button"
                            class="btn btn-sm btn-success"
                            data-bs-toggle="modal"
                            data-bs-target="#completeMaintenanceModal"
                            data-id="<?= esc($item['MaBaoTri']) ?>"
                            title="Hoàn thành">

                            <i class="bi bi-check-circle"></i>
                          </button>

                        </div>
                      </td>
                    </tr>

                  <?php endforeach; ?>

                <?php else: ?>

                  <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                      Không có phiếu bảo trì đang xử lý.
                    </td>
                  </tr>

                <?php endif; ?>

              </tbody>

            </table>
          </div>

        </div>

      </div>

    </div>

  </div>

</div>

<!-- MODAL TIẾP NHẬN BẢO TRÌ -->
<div class="modal fade" id="receiveMaintenanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-clipboard-check me-2"></i>
          Tiếp nhận bảo trì
        </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/tiepnhan') ?>
      </div>

    </div>
  </div>
</div>
<!-- MODAL CHI TIẾT BẢO TRÌ -->
<div class="modal fade" id="detailMaintenanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">

    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-eye me-2"></i>
          Chi tiết phiếu bảo trì
        </h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/chitiet_xuly') ?>
      </div>

    </div>

  </div>
</div>
<!-- Modal xác nhận hủy phiếu -->
<div class="modal fade" id="cancelMaintenanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-exclamation-triangle text-warning me-2"></i>
          Xác nhận hủy phiếu
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p class="mb-2">
          Anh có chắc chắn muốn hủy phiếu bảo trì này không?
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
          Đóng
        </button>

        <form id="cancelMaintenanceForm" method="post">
          <?= csrf_field() ?>

          <button type="submit" class="btn btn-danger">
            <i class="bi bi-x-circle me-1"></i>
            Xác nhận hủy
          </button>
        </form>
      </div>

    </div>
  </div>
</div>
<!-- Modal hoàn thành bảo trì -->
<div class="modal fade" id="completeMaintenanceModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title fw-bold">
          <i class="bi bi-check-circle text-success me-2"></i>
          Hoàn thành bảo trì
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?= $this->include('bao_tri/modals/hoanthanh_baotri', ['errors' => $errors]) ?>
      </div>

    </div>
  </div>
</div>
<script>
  const baseUrlBaoTriDelete = "<?= base_url('bao-tri/delete') ?>";
</script>

<script src="<?= base_url('assets/js/bao_tri_xu_ly.js') ?>"></script>

<?php if ($showCompleteModal): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const modalElement = document.getElementById('completeMaintenanceModal');

      if (modalElement) {
        new bootstrap.Modal(modalElement).show();
      }
    });
  </script>
<?php endif; ?>
<?= $this->endSection() ?>