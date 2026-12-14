document.addEventListener('DOMContentLoaded', function () {

    const toastElement = document.getElementById('liveToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();
    }

    // Modal xóa danh mục
    const deleteModal = document.getElementById('deleteEmployeesModal');

    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteEmployeesId').value = id;
            document.getElementById('deleteEmployeesName').textContent = name;
        });
    }

});

// Mở modal thêm
if (window.employeesPage.openCreate) {
    new bootstrap.Modal(document.getElementById('createEmployeesModal')).show();
}

// Mở modal chi tiết
if (window.employeesPage.openDetail) {
    new bootstrap.Modal(document.getElementById('detailEmployeesModal')).show();
}

// Mở modal sửa
if (window.employeesPage.openEdit) {
    new bootstrap.Modal(document.getElementById('editEmployeesModal')).show();
}
