// Xác nhận thao tác Thùng rác
function confirmDeviceTrashAction(url, message, text, color) {
  document.getElementById("deviceTrashActionForm").action = url;

  document.getElementById("deviceTrashActionMessage").textContent = message;

  const button = document.getElementById("deviceTrashActionButton");

  button.textContent = text;
  button.className = "btn " + color;

  bootstrap.Modal.getOrCreateInstance(
    document.getElementById("deviceTrashActionModal"),
  ).show();
}
window.confirmDeviceTrashAction = confirmDeviceTrashAction;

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

  // xem truoc anh khi them
  const imageInput = document.getElementById("HinhAnh");
  const imagePreview = document.getElementById("previewDeviceImage");

  if (imageInput && imagePreview) {
    imageInput.addEventListener("change", function () {
      const file = this.files[0];

      if (!file) {
        imagePreview.src = "";
        imagePreview.classList.add("d-none");
        return;
      }

      const imageUrl = URL.createObjectURL(file);

      imagePreview.src = imageUrl;
      imagePreview.classList.remove("d-none");
    });
  }
  // xem truoc anh khi chinh sua
  const editImageInput = document.getElementById("editHinhAnh");
  const editImagePreview = document.getElementById("previewDeviceImageEdit");

  if (editImageInput && editImagePreview) {
    editImageInput.addEventListener("change", function () {
      const file = this.files[0];

      if (!file) {
        editImagePreview.src = "";
        editImagePreview.classList.add("d-none");
        return;
      }

      const imageUrl = URL.createObjectURL(file);

      editImagePreview.src = imageUrl;
      editImagePreview.classList.remove("d-none");
    });
  }

  // AJAX
  const filterForm = document.getElementById("filterDeviceForm");
  const tableBody = document.getElementById("deviceTableBody");
  const pagination = document.getElementById("devicePagination");

  function loadDevices(page = 1) {
    if (!tableBody || !pagination) return;

    const formData = filterForm ? new FormData(filterForm) : new FormData();
    const params = new URLSearchParams(formData);
    params.set("page", page);

    if (window.devicePage.isTrash) {
      params.set("trash", "1");
    }
    fetch(`${window.devicePage.filterUrl}?${params.toString()}`, {
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error("Không thể tải danh sách thiết bị");
        }
        return response.json();
      })
      .then((result) => {
        if (!result.success) {
          throw new Error("Lọc thiết bị thất bại.");
        }
        tableBody.innerHTML = renderDevices(result.devices, page);
        pagination.innerHTML = result.pager;
      })
      .catch((error) => {
        console.error(error);
      });
  }
  window.loadDevices = loadDevices;
  loadDevices(1);

  // AJAX phân trang
  if (pagination) {
    pagination.addEventListener("click", function (event) {
      const link = event.target.closest("a");

      if (!link) return;

      event.preventDefault();

      const url = new URL(link.href);
      const page = url.searchParams.get("page") || 1;

      loadDevices(page);
    });
  }

  // xử lý lọc
  const selectFilter = ["category", "status", "supplier"];

  selectFilter.forEach((id) => {
    const select = document.getElementById(id);
    if (select) {
      select.addEventListener("change", function () {
        loadDevices(1);
      });
    }
  });
  // xử lý tìm kiếm
  const textFilters = ["keyword", "brand"];

  let searchTimer;

  textFilters.forEach((id) => {
    const input = document.getElementById(id);

    if (input) {
      input.addEventListener("input", function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
          loadDevices(1);
        }, 400);
      });
    }
  });

  const clearFilters = document.getElementById("clearDeviceFilters");

  if (clearFilters) {
    clearFilters.addEventListener("click", function (event) {
      event.preventDefault();

      filterForm.reset();

      loadDevices(1);
    });
  }
});

function renderDevices(devices, page = 1) {
  const isAdmin = window.devicePage.isAdmin;
  const isTrash = window.devicePage.isTrash;
  // Kiểm tra danh sách thiết bị
  if (devices.length === 0) {
    return `
            <tr>
                <td colspan="10" class="text-center text-muted py-4">
                    Chưa có dữ liệu thiết bị
                </td>
            </tr>
        `;
  }

  return devices
    .map((tb, index) => {
      // Trạng thái thiết bị
      const trangThai = {
        co_san: ["Có sẵn", "success"],
        cho_ban_giao: ["Chờ bàn giao", "info"],
        dang_su_dung: ["Đang sử dụng", "primary"],
        hong: ["Hỏng", "danger"],
        bao_tri: ["Bảo trì", "warning"],
        mat: ["Đã mất", "dark"],
      };

      const status = trangThai[tb.TrangThai] || ["Không xác định", "secondary"];

      // Định dạng ngày mua
      const ngayMua = tb.NgayMua
        ? new Date(tb.NgayMua).toLocaleDateString("vi-VN")
        : "Chưa cập nhật";

      // Hình ảnh thiết bị
      const hinhAnh = tb.HinhAnh
        ? `
                <img src="${window.devicePage.baseUrl}${tb.HinhAnh}"
                    alt="Ảnh thiết bị"
                    class="img-thumbnail"
                    style="width: 60px; height: 60px; object-fit: cover;">
            `
        : `<span class="text-muted">Chưa có ảnh</span>`;

      const viewButton = `
            <a href="${window.devicePage.detailUrl}/${tb.MaTB}"
                class="btn btn-info btn-sm"
                title="Xem chi tiết">
                <i class="bi bi-eye"></i>
            </a>
        `;
      // Nút thao tác trong thùng rác
      const trashActions = `
        <button type="button"
          class="btn btn-success btn-sm"
          title="Khôi phục"
          onclick="confirmDeviceTrashAction(
            '${window.devicePage.baseUrl}thiet-bi/restore/${tb.MaTB}',
            'Bạn có chắc chắn muốn khôi phục thiết bị này?',
            'Khôi phục',
            'btn-success'
          )">
          <i class="bi bi-arrow-counterclockwise"></i>
        </button>

        <button type="button"
          class="btn btn-danger btn-sm"
          title="Xóa vĩnh viễn"
          onclick="confirmDeviceTrashAction(
            '${window.devicePage.baseUrl}thiet-bi/force-delete/${tb.MaTB}',
            'Thiết bị sẽ bị xóa vĩnh viễn và không thể khôi phục. Bạn có chắc chắn?',
            'Xóa vĩnh viễn',
            'btn-danger'
          )">
          <i class="bi bi-trash3-fill"></i>
        </button>
      `;

      const adminActions = isAdmin
        ? `
                <form action="${window.devicePage.editUrl}"
                    method="POST"
                    class="d-inline">

                    <input type="hidden" name="MaTB" value="${tb.MaTB}">

                    <input type="hidden"
                        name="${window.devicePage.csrfName}"
                        value="${window.devicePage.csrfHash}">

                    <button type="submit"
                        class="btn btn-warning btn-sm"
                        title="Chỉnh sửa">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                </form>

                <button type="button"
                    class="btn btn-danger btn-sm"
                    title="Xóa"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteDeviceModal"
                    data-id="${tb.MaTB}"
                    data-name="${tb.TenThietBi}">
                    <i class="bi bi-trash"></i>
                </button>
            `
        : "";

      // Ghép các nút thao tác
      const actions = `
            <td class="text-center text-nowrap">
                ${isTrash ? trashActions : `${viewButton}${adminActions}`}
            </td>
        `;

      return `
            <tr>
                <td>${(Number(page) - 1) * 10 + index + 1}</td>

                <td>${hinhAnh}</td>

                <td>${tb.MaTaiSan || ""}</td>

                <td>${tb.TenThietBi || ""}</td>

                <td>${tb.TenDanhMuc || ""}</td>

                <td>${tb.ThuongHieu || ""}</td>

                <td>${tb.TenNCC || "Chưa có"}</td>

                <td>${ngayMua}</td>

                <td>
                    <span class="badge text-bg-${status[1]}">
                        ${status[0]}
                    </span>
                </td>

                ${actions}
            </tr>
        `;
    })
    .join("");
}
