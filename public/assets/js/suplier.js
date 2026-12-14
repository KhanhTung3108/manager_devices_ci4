document.addEventListener('DOMContentLoaded', function () {

    const toastElement = document.getElementById('liveToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();
    }

    // Modal xóa danh mục
    const deleteModal = document.getElementById('deleteSuplierModal');

    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteSuplierId').value = id;
            document.getElementById('deleteSuplierName').textContent = name;
        });
    }

});

// Mở modal thêm
if (window.suplierPage.openCreate) {
    new bootstrap.Modal(document.getElementById('createSuplierModal')).show();
}

// Mở modal chi tiết
if (window.suplierPage.openDetail) {
    new bootstrap.Modal(document.getElementById('detailSuplierModal')).show();
}

// Mở modal sửa
if (window.suplierPage.openEdit) {
    new bootstrap.Modal(document.getElementById('editSuplierModal')).show();
}
