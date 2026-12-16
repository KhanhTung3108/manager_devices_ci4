document.addEventListener("DOMContentLoaded", function () {
  const toastElement = document.getElementById("liveToast");
  if (toastElement) {
    const toast = new bootstrap.Toast(toastElement, {
      delay: 4000,
    });

    toast.show();
  }

  // Modal xóa thiết bị
  const deleteModal = document.getElementById("deleteDeviceModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      document.getElementById("deleteDeviceName").textContent = name;

      const form = document.getElementById("deleteDeviceForm");
      const baseUrl = form.dataset.url;
      form.action = `${baseUrl}/${id}`;
    });
  }

  // Modal thêm
  if (window.devicePage?.openCreate) {
    const modal = document.getElementById("createDeviceModal");
    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Modal chi tiết
  if (window.devicePage?.openDetail) {
    const modal = document.getElementById("detailDeviceModal");
    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
      // window.history.replaceState({}, "", "thiet-bi");
    }
  }

  // Modal sửa
  if (window.devicePage?.openEdit) {
    const modal = document.getElementById("editDeviceModal");
    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
