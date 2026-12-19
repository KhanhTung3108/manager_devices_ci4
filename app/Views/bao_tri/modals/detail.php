<?php if (!empty($chiTietBaoTri)): ?>

  <div class="mb-3">
    <label class="form-label text-muted">Mã phiếu bảo trì</label>
    <input type="text" class="form-control"
      value="<?= esc($chiTietBaoTri['MaBaoTri']) ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Thiết bị</label>
    <input type="text" class="form-control"
      value="<?= esc($chiTietBaoTri['MaTaiSan'] . ' - ' . $chiTietBaoTri['TenThietBi']) ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Loại bảo trì</label>
    <input type="text" class="form-control"
      value="<?= esc($chiTietBaoTri['LoaiBaoTri'] === 'sua_chua' ? 'Sửa chữa' : 'Bảo dưỡng') ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Ngày bảo trì</label>
    <input type="text" class="form-control"
      value="<?= esc(date('d/m/Y', strtotime($chiTietBaoTri['NgayBaoTri']))) ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Nội dung bảo trì</label>
    <textarea class="form-control" rows="3" readonly><?= esc($chiTietBaoTri['NoiDung'] ?? 'Chưa có nội dung') ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Người báo hỏng</label>
    <input type="text" class="form-control"
      value="<?= esc($chiTietBaoTri['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Người xử lý</label>
    <input type="text" class="form-control"
      value="<?= esc($chiTietBaoTri['TenNguoiXuLy'] ?? 'Chưa phân công') ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Trạng thái</label>
    <input type="text" class="form-control"
      value="<?= esc([
                'cho_xu_ly' => 'Chờ xử lý',
                'dang_xu_ly' => 'Đang xử lý',
                'hoan_thanh' => 'Hoàn thành',
                'da_huy' => 'Đã hủy'
              ][$chiTietBaoTri['TrangThai']] ?? 'Không xác định') ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Ngày hoàn thành</label>
    <input type="text" class="form-control"
      value="<?= !empty($chiTietBaoTri['NgayHoanThanh']) ? esc(date('d/m/Y', strtotime($chiTietBaoTri['NgayHoanThanh']))) : 'Chưa hoàn thành' ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Chi phí</label>
    <input type="text" class="form-control"
      value="<?= $chiTietBaoTri['ChiPhi'] !== null ? esc(number_format($chiTietBaoTri['ChiPhi'], 0, ',', '.') . ' VNĐ') : 'Chưa có chi phí' ?>"
      readonly>
  </div>

  <div class="mb-3">
    <label class="form-label text-muted">Kết quả bảo trì</label>
    <textarea class="form-control" rows="3" readonly><?= esc($chiTietBaoTri['KetQua'] ?? 'Chưa có kết quả') ?></textarea>
  </div>

<?php endif; ?>