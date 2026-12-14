document.addEventListener('DOMContentLoaded', function () {

    const toastElement = document.getElementById('liveToast');
    if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
            delay: 4000
        });

        toast.show();
    }

    // Modal xóa danh mục
    const deleteModal = document.getElementById('deleteCategoryModal');

    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');

            document.getElementById('deleteCategoryId').value = id;
            document.getElementById('deleteCategoryName').textContent = name;
        });
    }

});

// Mở modal thêm
if (window.categoryPage.openCreate) {
    new bootstrap.Modal(document.getElementById('createCategoryModal')).show();
}

// Mở modal chi tiết
if (window.categoryPage.openDetail) {
    new bootstrap.Modal(document.getElementById('detailCategoryModal')).show();
}

// Mở modal sửa
if (window.categoryPage.openEdit) {
    new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}
