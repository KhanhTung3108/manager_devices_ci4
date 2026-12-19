document.addEventListener("DOMContentLoaded", function () {
  const toastElement = document.getElementById("liveToast");

  if (toastElement) {
    const toast = new bootstrap.Toast(toastElement, {
      delay: 4000,
    });

    toast.show();
  }

  // Modal xóa phiếu bảo trì
  const deleteModal = document.getElementById("deleteMaintenanceModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      if (!button) return;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      const maintenanceName = document.getElementById("deleteMaintenanceName");
      const form = document.getElementById("deleteMaintenanceForm");

      if (maintenanceName) {
        maintenanceName.textContent = name || "";
      }

      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }

  // Trạng thái các modal của trang bảo trì
  const maintenancePage = window.maintenancePage || {};

  // Mở modal thêm
  if (maintenancePage.openCreate) {
    const modal = document.getElementById("createMaintenanceModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết
  if (maintenancePage.openDetail) {
    const modal = document.getElementById("detailMaintenanceModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal sửa
  if (maintenancePage.openEdit) {
    const modal = document.getElementById("editMaintenanceModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
