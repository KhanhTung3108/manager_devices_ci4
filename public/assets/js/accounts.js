document.addEventListener("DOMContentLoaded", function () {
  // Hiển thị Toast
  const toastElement = document.getElementById("liveToast");

  if (toastElement) {
    const toast = new bootstrap.Toast(toastElement, {
      delay: 4000,
    });

    toast.show();
  }

  // Modal xóa tài khoản
  const deleteModal = document.getElementById("deleteAccountModal");

  if (deleteModal) {
    deleteModal.addEventListener("show.bs.modal", function (event) {
      const button = event.relatedTarget;

      if (!button) return;

      const id = button.getAttribute("data-id");
      const username = button.getAttribute("data-username");

      const accountName = document.getElementById("deleteAccountName");
      const form = document.getElementById("deleteAccountForm");

      if (accountName) {
        accountName.textContent = username || "";
      }

      if (form && id) {
        const baseUrl = form.dataset.url;
        form.action = `${baseUrl}/${id}`;
      }
    });
  }

  // Trạng thái các modal của trang tài khoản
  const accountPage = window.accountPage || {};

  // Mở modal thêm tài khoản
  if (accountPage.openCreate) {
    const modal = document.getElementById("createAccountModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết tài khoản
  if (accountPage.openDetail) {
    const modal = document.getElementById("detailAccountModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal sửa tài khoản
  if (accountPage.openEdit) {
    const modal = document.getElementById("editAccountModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }
});
