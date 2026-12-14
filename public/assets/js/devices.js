document.addEventListener('DOMContentLoaded', function () {

    const toastElement = document.getElementById('liveToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();
    }

    // Modal xóa thiết bị
    const deleteModal = document.getElementById('deleteDeviceModal');

    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteDeviceId').value = id;
            document.getElementById('deleteDeviceName').textContent = name;
        });
    }

});

// Mở modal thêm
if (window.devicePage.openCreate) {
    new bootstrap.Modal(document.getElementById('createDeviceModal')).show();
}

// Mở modal chi tiết
if (window.devicePage.openDetail) {
    new bootstrap.Modal(document.getElementById('detailDeviceModal')).show();
}

// Mở modal sửa
if (window.devicePage.openEdit) {
    new bootstrap.Modal(document.getElementById('editDeviceModal')).show();
}
