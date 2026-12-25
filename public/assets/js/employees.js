// Xác nhận thao tác Thùng rác
function confirmEmployeesTrashAction(url, message, text, color) {
  document.getElementById("employeesTrashActionForm").action = url;

  document.getElementById("employeesTrashActionMessage").textContent = message;

  const button = document.getElementById("employeesTrashActionButton");

  button.textContent = text;
  button.className = "btn " + color;

  bootstrap.Modal.getOrCreateInstance(
    document.getElementById("employeesTrashActionModal"),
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

  // Modal xóa nhân viên
  const deleteModal = document.getElementById("deleteEmployeesModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      if (!button) return;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      const employeeName = document.getElementById("deleteEmployeesName");
      const form = document.getElementById("deleteEmployeesForm");

      if (employeeName) {
        employeeName.textContent = name || "";
      }

      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }

  // Trạng thái các modal của trang nhân viên
  const employeesPage = window.employeesPage || {};

  // Mở modal thêm
  if (employeesPage.openCreate) {
    const modal = document.getElementById("createEmployeesModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết
  if (employeesPage.openDetail) {
    const modal = document.getElementById("detailEmployeesModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal sửa
  if (employeesPage.openEdit) {
    const modal = document.getElementById("editEmployeesModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
