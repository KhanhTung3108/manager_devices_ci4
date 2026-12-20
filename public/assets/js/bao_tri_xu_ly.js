
document.addEventListener('DOMContentLoaded', function () {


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
