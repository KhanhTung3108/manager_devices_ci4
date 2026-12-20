<?php

/**
 * @var array $item
 */
?>
<?php
$loaiBaoTri = [
    'sua_chua'  => 'Sửa chữa',
    'bao_duong' => 'Bảo dưỡng',
];

$trangThai = [
    'cho_xu_ly'  => 'Chờ xử lý',
    'dang_xu_ly' => 'Đang xử lý',
    'hoan_thanh' => 'Hoàn thành',
    'da_huy'     => 'Đã hủy',
];

$ngayBaoTri = !empty($item['NgayBaoTri']) ? date('d/m/Y', strtotime($item['NgayBaoTri'])) : 'Chưa xác định';

$ngayHoanThanh = !empty($item['NgayHoanThanh']) ? date('d/m/Y', strtotime($item['NgayHoanThanh'])) : 'Chưa hoàn thành';

$chiPhi = !empty($item['ChiPhi']) ? number_format((float) $item['ChiPhi'], 0, ',', '.') . ' VNĐ' : 'Chưa có chi phí';
?>

<div class="mb-3">
    <label class="form-label text-muted">Mã phiếu bảo trì</label>
    <input type="text" class="form-control" value="#<?= esc($item['MaBaoTri']) ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Thiết bị</label>
    <input type="text" class="form-control" value="<?= esc($item['MaTaiSan'] . ' - ' . $item['TenThietBi']) ?>"readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Loại bảo trì</label>
    <input type="text" class="form-control" value="<?= esc($loaiBaoTri[$item['LoaiBaoTri']] ?? 'Không xác định') ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Ngày bảo trì</label>
    <input type="text" class="form-control" value="<?= esc($ngayBaoTri) ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Nội dung bảo trì</label>
    <textarea class="form-control" rows="3" readonly><?= esc($item['NoiDung'] ?? 'Chưa có nội dung') ?></textarea>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Người báo hỏng</label>
    <input type="text" class="form-control" value="<?= esc($item['TenNguoiBaoHong'] ?? 'Chưa xác định') ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Người xử lý</label>
    <input type="text" class="form-control" value="<?= esc($item['TenNguoiXuLy'] ?? 'Chưa phân công') ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Trạng thái</label>
    <input type="text" class="form-control" value="<?= esc($trangThai[$item['TrangThai']] ?? 'Không xác định') ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Ngày hoàn thành</label>
    <input type="text" class="form-control" value="<?= esc($ngayHoanThanh) ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Chi phí</label>
    <input type="text" class="form-control" value="<?= esc($chiPhi) ?>" readonly>
</div>

<div class="mb-3">
    <label class="form-label text-muted">Kết quả bảo trì</label>
    <textarea class="form-control" rows="3" readonly><?= esc($item['KetQua'] ?? 'Chưa có kết quả') ?></textarea>
</div>