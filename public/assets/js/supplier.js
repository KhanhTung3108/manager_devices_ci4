// Xác nhận thao tác Thùng rác
function confirmSupplierTrashAction(url, message, text, color) {
  document.getElementById("supplierTrashActionForm").action = url;

  document.getElementById("supplierTrashActionMessage").textContent = message;

  const button = document.getElementById("supplierTrashActionButton");

  button.textContent = text;
  button.className = "btn " + color;

  bootstrap.Modal.getOrCreateInstance(document.getElementById("supplierTrashActionModal"),).show();
}
document.addEventListener("DOMContentLoaded", function () {
  const toastElement = document.getElementById("liveToast");
  if (toastElement) {
    const toast = new bootstrap.Toast(toastElement, {
      delay: 4000,
    });

    toast.show();
  }

  // Modal xóa danh mục
  const deleteModal = document.getElementById("deleteSupplierModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      if (!button) return;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      const supplierName = document.getElementById("deleteSupplierName");
      const form = document.getElementById("deleteSupplierForm");

      if (supplierName) {
        supplierName.textContent = name || "";
      }
      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }
  // Trạng thái các modal của trang danh mục
  const supplierPage = window.supplierPage || {};

  // Mở modal thêm
  if (supplierPage.openCreate) {
    const modal = document.getElementById("createSupplierModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết
  if (supplierPage.openDetail) {
    const modal = document.getElementById("detailSupplierModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal sửa
  if (supplierPage.openEdit) {
    const modal = document.getElementById("editSupplierModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
