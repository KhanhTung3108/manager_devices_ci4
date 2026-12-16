document.addEventListener("DOMContentLoaded", function () {
  // Toast thông báo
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

      if (!button) return;

      const id = button.getAttribute("data-id");
      const name = button.getAttribute("data-name");

      const deviceName = document.getElementById("deleteDeviceName");
      const form = document.getElementById("deleteDeviceForm");

      if (deviceName) {
        deviceName.textContent = name || "";
      }

      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }

  // Modal thêm thiết bị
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
    }
  }

  // Modal sửa thiết bị
  if (window.devicePage?.openEdit) {
    const modal = document.getElementById("editDeviceModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
