<form action="<?= base_url('xu-ly-bao-tri/tiep-nhan') ?>" method="post">

  <?= csrf_field() ?>

  <input type="hidden" name="MaBaoTri" id="receiveMaBaoTri">

  <div id="technicianAssigned" class="alert alert-info d-none">
    <i class="bi bi-person-check me-2"></i>
    Phiếu đã được phân công cho:
    <strong id="technicianAssignedName"></strong>

    <input type="hidden" name="NguoiXuLy" id="receiveNguoiXuLy">
  </div>

  <div id="technicianSelectGroup">

    <label for="receiveTechnician" class="form-label">
      Nhân viên tiếp nhận <span class="text-danger">*</span>
    </label>

    <select
      name="NguoiXuLy"
      id="receiveTechnician"
      class="form-select">

      <option value="">-- Chọn nhân viên kỹ thuật --</option>

      <?php foreach ($nhanVienKyThuat ?? [] as $nv): ?>
        <option value="<?= esc($nv['MaNV']) ?>">
          <?= esc($nv['HoTen']) ?>
        </option>
      <?php endforeach; ?>

    </select>

    <div class="form-text">
      Vui lòng chọn nhân viên kỹ thuật trước khi tiếp nhận phiếu.
    </div>

  </div>

  <div class="modal-footer px-0 pb-0 mt-3">

    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
      Đóng
    </button>

    <button type="submit" class="btn btn-success">
      <i class="bi bi-check-circle me-1"></i>
      Xác nhận tiếp nhận
    </button>

  </div>

</form>