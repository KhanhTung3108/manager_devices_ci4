// Hàm xác nhận thao tác Thùng rác
function confirmTrashAction(url, message, text, color) {
  document.getElementById("trashActionForm").action = url;
  document.getElementById("trashActionMessage").textContent = message;

  const button = document.getElementById("trashActionButton");
  button.textContent = text;
  button.className = "btn " + color;

  bootstrap.Modal.getOrCreateInstance(
    document.getElementById("trashActionModal"),
  ).show();
}
document.addEventListener("DOMContentLoaded", function () {
  // Hiển thị Toast
  const toastElement = document.getElementById("liveToast");

  if (toastElement) {
    const toast = new bootstrap.Toast(toastElement, {
      delay: 4000,
    });

    toast.show();
  }

  // Modal xóa danh mục
  // Modal xóa danh mục
  const deleteModal = document.getElementById("deleteCategoryModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      if (!button) return;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      const categoryName = document.getElementById("deleteCategoryName");
      const form = document.getElementById("deleteCategoryForm");

      if (categoryName) {
        categoryName.textContent = name || "";
      }

      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }
  // Trạng thái các modal của trang danh mục
  const categoryPage = window.categoryPage || {};

  // Mở modal thêm
  if (categoryPage.openCreate) {
    const modal = document.getElementById("createCategoryModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết
  if (categoryPage.openDetail) {
    const modal = document.getElementById("detailCategoryModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal sửa
  if (categoryPage.openEdit) {
    const modal = document.getElementById("editCategoryModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
