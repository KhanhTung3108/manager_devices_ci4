
document.addEventListener('DOMContentLoaded', function () {

    // Modal chi tiết bảo trì
    const detailModal = document.getElementById('detailMaintenanceModal');

    if (detailModal) {
        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const data = button.dataset;

            function formatDate(date) {
                if (!date) return 'Chưa hoàn thành';

                const parts = date.split('-');

                if (parts.length !== 3) return date;

                return `${parts[2]}/${parts[1]}/${parts[0]}`;
            }

            document.getElementById('detailMaBaoTri').value = data.ma;
            document.getElementById('detailThietBi').value =
                `${data.mataisan} - ${data.tenthietbi}`;

            document.getElementById('detailLoaiBaoTri').value =
                data.loai === 'sua_chua' ? 'Sửa chữa' : 'Bảo dưỡng';

            document.getElementById('detailNgayBaoTri').value = formatDate(data.ngay);
            document.getElementById('detailNoiDung').value = data.noidung || 'Chưa có nội dung';
            document.getElementById('detailNguoiBaoHong').value = data.nguoibao || 'Chưa xác định';
            document.getElementById('detailNguoiXuLy').value = data.nguoixuly || 'Chưa phân công';

            const trangThai = {
                cho_xu_ly: 'Chờ xử lý',
                dang_xu_ly: 'Đang xử lý',
                hoan_thanh: 'Hoàn thành',
                da_huy: 'Đã hủy'
            };

            document.getElementById('detailTrangThai').value =
                trangThai[data.trangthai] || 'Không xác định';

            document.getElementById('detailNgayHoanThanh').value =
                formatDate(data.ngayhoanthanh);

            document.getElementById('detailChiPhi').value =
                data.chiphi
                    ? Number(data.chiphi).toLocaleString('vi-VN') + ' VNĐ'
                    : 'Chưa có chi phí';

            document.getElementById('detailKetQua').value =
                data.ketqua || 'Chưa có kết quả';
        });
    }

    // Modal tiếp nhận bảo trì
    const receiveModal = document.getElementById('receiveMaintenanceModal');

    if (receiveModal) {
        receiveModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const maBaoTri = button.getAttribute('data-id');
            const maNhanVien = button.getAttribute('data-technician');
            const tenNhanVien = button.getAttribute('data-technician-name');

            document.getElementById('receiveMaBaoTri').value = maBaoTri;

            const assignedGroup = document.getElementById('technicianAssigned');
            const selectGroup = document.getElementById('technicianSelectGroup');

            const technicianSelect = document.getElementById('receiveTechnician');
            const technicianHidden = document.getElementById('receiveNguoiXuLy');

            if (maNhanVien) {
                assignedGroup.classList.remove('d-none');
                selectGroup.classList.add('d-none');

                document.getElementById('technicianAssignedName').textContent =
                    tenNhanVien;

                technicianHidden.value = maNhanVien;
                technicianSelect.disabled = true;
                technicianSelect.required = false;
            } else {
                assignedGroup.classList.add('d-none');
                selectGroup.classList.remove('d-none');

                technicianSelect.disabled = false;
                technicianSelect.required = true;
                technicianSelect.value = '';

                technicianHidden.value = '';
            }
        });
    }

    // Modal hủy phiếu bảo trì
    const cancelModal = document.getElementById('cancelMaintenanceModal');

    if (cancelModal) {
        cancelModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const maBaoTri = button.getAttribute('data-id');

            document.getElementById('cancelMaintenanceForm').action =
                baseUrlBaoTriDelete + '/' + maBaoTri;
        });
    }

    // Modal hoàn thành bảo trì
    const completeModal = document.getElementById('completeMaintenanceModal');

    if (completeModal) {
        completeModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const maBaoTri = button.getAttribute('data-id');

            document.getElementById('completeMaBaoTri').value = maBaoTri;
        });
    }

});
