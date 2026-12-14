document.addEventListener('DOMContentLoaded', function () {

    const toastElement = document.getElementById('liveToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();
    }

    // Modal xóa danh mục
    const deleteModal = document.getElementById('deleteMaintenanceModal');

    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteMaintenanceId').value = id;
            document.getElementById('deleteMaintenanceName').textContent = name;
        });
    }

});

// Mở modal thêm
if (window.maintenancePage.openCreate) {
    new bootstrap.Modal(document.getElementById('createMaintenanceModal')).show();
}

// Mở modal chi tiết
if (window.maintenancePage.openDetail) {
    new bootstrap.Modal(document.getElementById('detailMaintenanceModal')).show();
}

// Mở modal sửa
if (window.maintenancePage.openEdit) {
    new bootstrap.Modal(document.getElementById('editMaintenanceModal')).show();
}
