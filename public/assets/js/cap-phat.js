document.addEventListener("DOMContentLoaded", function () {
  // Các phần tử HTML
  const filterForm = document.getElementById("filterCapPhatForm");
  const keywordInput = document.getElementById("keyword");
  const statusSelect = document.getElementById("trangThai");
  const resetButton = document.getElementById("btnResetFilter");
  const tableBody = document.getElementById("capPhatTableBody");
  const pagination = document.getElementById("capPhatPagination");

  const page = window.capPhatPage || {};

  // Mở modal tạo phiếu
  if (page.openCreate) {
    const modal = document.getElementById("createCapPhatModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chi tiết
  if (page.openDetail) {
    const modal = document.getElementById("detailCapPhatModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Mở modal chỉnh sửa
  if (page.openEdit) {
    const modal = document.getElementById("editCapPhatModal");

    if (modal) {
      bootstrap.Modal.getOrCreateInstance(modal).show();
    }
  }

  // Kiểm tra thành phần AJAX
  if (!tableBody || !pagination || !page.filterUrl) return;

  // Hiển thị trạng thái phiếu
  function renderStatus(status) {
    const statusList = {
      cho_ban_giao: ["Chờ bàn giao", "info"],
      dang_su_dung: ["Đang sử dụng", "primary"],
      thu_hoi_mot_phan: ["Thu hồi một phần", "warning"],
      da_thu_hoi: ["Đã thu hồi", "success"],
      da_huy: ["Đã hủy", "danger"],
    };

    const item = statusList[status] || ["Không xác định", "secondary"];

    return `
            <span class="badge text-bg-${item[1]}">
                ${item[0]}
            </span>
        `;
  }

  // Render nút thao tác
  function renderActions(phieu) {
    const id = phieu.MaPhieu;

    // Xem chi tiết
    const detailButton = `
            <button type="button"
                class="btn btn-info btn-sm"
                title="Xem chi tiết"
                data-bs-toggle="modal"
                data-bs-target="#detailCapPhatModal"
                data-id="${id}">
                <i class="bi bi-eye"></i>
            </button>
        `;

    let actions = detailButton;

    // Phiếu chờ bàn giao
    if (phieu.TrangThai === "cho_ban_giao") {
      actions += `
                <button type="button"
                    class="btn btn-warning btn-sm"
                    title="Chỉnh sửa"
                    data-bs-toggle="modal"
                    data-bs-target="#editCapPhatModal"
                    data-id="${id}">
                    <i class="bi bi-pencil-square"></i>
                </button>

                <button type="button"
                    class="btn btn-success btn-sm"
                    title="Xác nhận bàn giao"
                    data-bs-toggle="modal"
                    data-bs-target="#banGiaoCapPhatModal"
                    data-id="${id}">
                    <i class="bi bi-check-circle"></i>
                </button>

                <button type="button"
                    class="btn btn-danger btn-sm"
                    title="Hủy phiếu"
                    data-bs-toggle="modal"
                    data-bs-target="#huyCapPhatModal"
                    data-id="${id}">
                    <i class="bi bi-x-circle"></i>
                </button>
            `;
    }

    // Phiếu đang sử dụng hoặc thu hồi một phần
    if (
      phieu.TrangThai === "dang_su_dung" ||
      phieu.TrangThai === "thu_hoi_mot_phan"
    ) {
      actions += `
                <button type="button"
            class="btn btn-warning btn-sm btn-open-thu-hoi"
            title="Thu hồi thiết bị"
            data-id="${id}">
            <i class="bi bi-arrow-return-left"></i>
            </button>
            `;
    }

    return `
            <div class="d-flex justify-content-center gap-1">
                ${actions}
            </div>
        `;
  }
  let capPhatData = [];
  // Render danh sách cấp phát
  function renderCapPhat(capPhat, currentPage = 1) {
    if (!capPhat || capPhat.length === 0) {
      return `
                <tr>
                    <td colspan="8"
                        class="text-center text-muted py-4">
                        Chưa có dữ liệu cấp phát
                    </td>
                </tr>
            `;
    }

    return capPhat
      .map((phieu, index) => {
        const ngayCapPhat = phieu.NgayCapPhat
          ? new Date(phieu.NgayCapPhat.replace(" ", "T")).toLocaleDateString(
              "vi-VN",
            )
          : "Chưa cập nhật";

        return `
                <tr>
                    <td>
                        ${(Number(currentPage) - 1) * 10 + index + 1}
                    </td>

                    <td>${phieu.MaPhieu ?? ""}</td>

                    <td>${phieu.HoTen ?? ""}</td>

                    <td>${ngayCapPhat}</td>

                    <td class="text-center">
                        ${phieu.SoLuongThietBi ?? 0}
                    </td>

                    <td>${phieu.TenNguoiCapPhat ?? ""}</td>

                    <td>${renderStatus(phieu.TrangThai)}</td>

                    <td class="text-center text-nowrap">
                        ${renderActions(phieu)}
                    </td>
                </tr>
            `;
      })
      .join("");
  }

  // AJAX tải danh sách
  function loadCapPhat(currentPage = 1) {
    const formData = filterForm ? new FormData(filterForm) : new FormData();

    const params = new URLSearchParams(formData);

    params.set("page", currentPage);

    tableBody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-4">
                    <div class="spinner-border spinner-border-sm text-primary"
                        role="status"></div>
                    <span class="ms-2">Đang tải dữ liệu...</span>
                </td>
            </tr>
        `;

    fetch(`${page.filterUrl}?${params.toString()}`, {
      method: "GET",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
    })
      .then((response) => {
        if (!response.ok) {
          throw new Error("Không thể tải danh sách cấp phát.");
        }

        return response.json();
      })
      .then((result) => {
        if (!result.success) {
          throw new Error(result.message || "Lọc dữ liệu thất bại.");
        }

        tableBody.innerHTML = renderCapPhat(result.capPhat, currentPage);

        pagination.innerHTML = result.pager || "";
        capPhatData = result.capPhat;
      })
      .catch((error) => {
        console.error(error);

        tableBody.innerHTML = `
                    <tr>
                        <td colspan="8"
                            class="text-center text-danger py-4">
                            ${error.message}
                        </td>
                    </tr>
                `;

        pagination.innerHTML = "";
      });
  }

  window.loadCapPhat = loadCapPhat;

  // Tải dữ liệu lần đầu
  loadCapPhat(1);

  // Phân trang AJAX
  pagination.addEventListener("click", function (event) {
    const link = event.target.closest("a");

    if (!link) return;

    event.preventDefault();

    const url = new URL(link.href);
    const currentPage = url.searchParams.get("page") || 1;

    loadCapPhat(currentPage);
  });

  // Lọc trạng thái
  if (statusSelect) {
    statusSelect.addEventListener("change", function () {
      loadCapPhat(1);
    });
  }

  // Tìm kiếm tự động
  let searchTimer;

  if (keywordInput) {
    keywordInput.addEventListener("input", function () {
      clearTimeout(searchTimer);

      searchTimer = setTimeout(function () {
        loadCapPhat(1);
      }, 400);
    });
  }

  // Reset bộ lọc
  if (resetButton && filterForm) {
    resetButton.addEventListener("click", function () {
      filterForm.reset();
      loadCapPhat(1);
    });
  }

  // Cập nhật số lượng thiết bị được chọn
  const deviceCheckboxes = document.querySelectorAll(".device-checkbox");
  const selectedCount = document.getElementById("selectedDeviceCount");

  function updateSelectedCount() {
    const count = document.querySelectorAll(".device-checkbox:checked").length;

    if (selectedCount) {
      selectedCount.textContent = `Đã chọn: ${count}`;
    }
  }

  deviceCheckboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", () => {
      updateSelectedCount();
      handleErrors("MaTB");
    });
  });

  updateSelectedCount();
  // thêm
  const createForm = document.querySelector("#createCapPhatForm");

  // Các trường trong form
  const createFields = {
    MaNV: document.getElementById("createMaNV"),
    TinhTrangCap: document.getElementById("createTinhTrangCap"),
    GhiChu: document.getElementById("createGhiChu"),
  };

  // Xử lý lỗi validation
  function handleErrors(errors = {}) {
    // Xóa lỗi cũ
    Object.keys(createFields)
      .concat("MaTB")
      .forEach((field) => {
        const input = createFields[field];
        const error = document.getElementById(`error-${field}`);

        input?.classList.remove("is-invalid");

        if (field === "MaTB") {
          document
            .querySelectorAll(".device-checkbox")
            .forEach((cb) => cb.classList.remove("is-invalid"));
        }

        if (error) {
          error.textContent = "";
          error.classList.remove("d-block");
        }
      });

    // Hiển thị lỗi mới
    Object.entries(errors).forEach(([field, message]) => {
      const input = createFields[field];
      const error = document.getElementById(`error-${field}`);

      if (!error) return;

      error.textContent = Array.isArray(message) ? message.join(", ") : message;

      if (field === "MaTB") {
        document
          .querySelectorAll(".device-checkbox")
          .forEach((cb) => cb.classList.add("is-invalid"));

        error.classList.add("d-block");
      } else {
        input?.classList.add("is-invalid");
      }
    });
  }

  // Xóa lỗi khi người dùng thay đổi dữ liệu
  createForm?.addEventListener("input", () => handleErrors());
  createForm?.addEventListener("change", () => handleErrors());

  if (createForm) {
    createForm.addEventListener("submit", function (event) {
      event.preventDefault();

      handleErrors();

      fetch(createForm.action, {
        method: "POST",
        headers: {
          "X-Requested-With": "XMLHttpRequest",
        },
        body: new FormData(createForm),
      })
        .then((response) => {
          return response.json().then((result) => ({
            response: response,
            result: result,
          }));
        })
        .then(({ response, result }) => {
          // Lỗi validation
          if (response.status === 422 && result.errors) {
            console.log("Lỗi validation:", result.errors);
            handleErrors(result.errors);
            return;
          }

          // Lỗi hệ thống hoặc lỗi chung
          if (!response.ok || !result.success) {
            showToast(
              result.message || "Có lỗi xảy ra khi tạo phiếu.",
              "danger",
            );
            return;
          }

          // Thành công
          const modalElement = document.getElementById("createCapPhatModal");

          bootstrap.Modal.getInstance(modalElement)?.hide();

          createForm.reset();
          handleErrors();
          updateSelectedCount();

          // Reset số lượng thiết bị
          const selectedCount = document.getElementById("selectedDeviceCount");

          if (selectedCount) {
            selectedCount.textContent = "Đã chọn: 0";
          }

          loadCapPhat(1);

          showToast(result.message, "success");
        })
        .catch((error) => {
          console.error(error);

          showToast("Không thể kết nối đến máy chủ.", "danger");
        });
    });
  }
  // xem
  function formatDate(date) {
    if (!date) return "----";

    return new Date(date.replace(" ", "T")).toLocaleString("vi-VN");
  }
  function renderDetailStatus(status) {
    const statuses = {
      cho_ban_giao: ["Chờ bàn giao", "info"],
      dang_su_dung: ["Đang sử dụng", "primary"],
      da_thu_hoi: ["Đã thu hồi", "success"],
      mat: ["Đã mất", "danger"],
    };

    const [label, color] = statuses[status] || ["Không xác định", "secondary"];

    return `<span class="badge text-bg-${color}">${label}</span>`;
  }
  function renderDetailDevices(chiTiet) {
    if (!chiTiet || chiTiet.length === 0) {
      return `
            <tr>
                <td colspan="8" class="text-center">Không có thiết bị.</td>
            </tr>
        `;
    }

    return chiTiet
      .map(
        (item, index) => `
          <tr>
            <td>${index + 1}</td>
            <td>${item.MaTaiSan ?? "---"}</td>
            <td>${item.TenThietBi ?? "---"}</td>
            <td>${item.ThuongHieu ?? "---"}</td>
            <td>${item.Model ?? "---"}</td>
            <td>${item.SoSerial ?? "---"}</td>
            <td>${item.TinhTrangCap ?? "---"}</td>
            <td>${renderDetailStatus(item.TrangThai)}</td>
        </tr>
    `,
      )
      .join("");
  }
  function renderDetailReturns(chiTiet) {
    const danhSachThuHoi = chiTiet.filter(
      (item) => item.TrangThai === "da_thu_hoi" || item.TrangThai === "mat",
    );

    if (danhSachThuHoi.length === 0) {
      return `
            <tr>
                <td colspan="5" class="text-center">
                    Chưa có thông tin thu hồi.
                </td>
            </tr>
        `;
    }

    return danhSachThuHoi
      .map(
        (item, index) => `
        <tr>
            <td>${index + 1}</td>
            <td>${item.MaTaiSan ?? "---"}</td>
            <td>${formatDate(item.NgayThuHoi)}</td>
            <td>${item.TinhTrangThuHoi ?? "---"}</td>
            <td>${item.GhiChuThuHoi ?? "---"}</td>
        </tr>
    `,
      )
      .join("");
  }
  function renderDetail(phieu, chiTiet) {
    document.getElementById("detailMaPhieu").textContent =
      phieu.MaPhieu ?? "---";

    document.getElementById("detailNgayCapPhat").textContent = formatDate(
      phieu.NgayCapPhat,
    );

    document.getElementById("detailNhanVien").textContent =
      phieu.HoTen ?? "---";

    document.getElementById("detailNguoiCapPhat").textContent =
      phieu.TenNguoiCapPhat ?? "---";

    document.getElementById("detailGhiChu").textContent =
      phieu.GhiChu || "Chưa có ghi chú";

    document.getElementById("detailTrangThai").innerHTML = renderStatus(
      phieu.TrangThai,
    );

    document.getElementById("detailDeviceTableBody").innerHTML =
      renderDetailDevices(chiTiet);

    document.getElementById("detailReturnTableBody").innerHTML =
      renderDetailReturns(chiTiet);
  }

  tableBody.addEventListener("click", (event) => {
    const button = event.target.closest(
      '[data-bs-target="#detailCapPhatModal"]',
    );
    if (!button) return;
    const id = button.dataset.id;

    const deviceBody = document.querySelector("#detailDeviceTableBody");
    const returnBody = document.querySelector("#detailReturnTableBody");

    deviceBody.innerHTML = `
        <tr>
            <td colspan="8" class="text-center">
                Đang tải dữ liệu...
            </td>
        </tr>
    `;

    returnBody.innerHTML = `
        <tr>
            <td colspan="5" class="text-center">
                Đang tải dữ liệu...
            </td>
        </tr>
    `;

    fetch(`${page.detailUrl}/${id}`, {
      method: "GET",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
    })
      .then((response) => {
        return response.json().then((result) => ({ response, result }));
      })
      .then(({ response, result }) => {
        if (!response.ok || !result.success) {
          throw new Error(result.message || "Không thể tải chi tiết phiếu.");
        }

        renderDetail(result.phieu, result.chiTiet);
      })
      .catch((error) => {
        deviceBody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center text-danger">
                        ${error.message}
                    </td>
                </tr>
            `;

        returnBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center">
                        Không thể tải thông tin thu hồi.
                    </td>
                </tr>
            `;

        showToast(error.message, "danger");
      });
  });

  // BINDING VÀ CHỈNH SỬA
  function renderEditDevices(thietBi) {
    if (!thietBi || thietBi.length === 0) {
      return `
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Không có thiết bị khả dụng.
                </td>
            </tr>
        `;
    }

    return thietBi
      .map(
        (tb) => `
        <tr>
            <td class="text-center">
                <input type="checkbox"
                    class="form-check-input edit-device-checkbox"
                    name="MaTB[]"
                    value="${tb.MaTB}"
                    ${Number(tb.DaChon) === 1 ? "checked" : ""}>
            </td>

            <td>${tb.MaTB}</td>
            <td>${tb.TenThietBi}</td>
            <td>${tb.ThuongHieu || "—"}</td>
        </tr>
    `,
      )
      .join("");
  }
  function updateEditSelectedCount() {
    const count = document.querySelectorAll(
      ".edit-device-checkbox:checked",
    ).length;

    const selectedCount = document.getElementById("editSelectedDeviceCount");

    if (selectedCount) {
      selectedCount.textContent = `Đã chọn: ${count}`;
    }
  }

  function renderEdit(phieu, thietBi, tinhTrangCap) {
    const editForm = document.getElementById("editCapPhatForm");
    editForm.action = `${page.updateUrl}/${phieu.MaPhieu}`;

    document.getElementById("editMaPhieu").value = phieu.MaPhieu ?? "";

    document.getElementById("editMaNV").value = phieu.MaNV ?? "";

    document.getElementById("editTinhTrangCap").value = tinhTrangCap ?? "";

    document.getElementById("editGhiChu").value = phieu.GhiChu ?? "";

    document.getElementById("editDeviceTableBody").innerHTML =
      renderEditDevices(thietBi);

    updateEditSelectedCount();
  }

  tableBody.addEventListener("click", (event) => {
    const button = event.target.closest('[data-bs-target="#editCapPhatModal"]');

    if (!button) return;

    const id = button.dataset.id;

    const deviceBody = document.querySelector("#editDeviceTableBody");
    deviceBody.innerHTML = `
        <tr>
            <td colspan="4" class="text-center">
                Đang tải dữ liệu...
            </td>
        </tr>
    `;

    fetch(`${page.editUrl}/${id}`, {
      method: "GET",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
    })
      .then((response) => {
        return response.json().then((result) => ({
          response,
          result,
        }));
      })
      .then(({ response, result }) => {
        if (!response.ok || !result.success) {
          throw new Error(result.message || "Không thể tải dữ liệu phiếu.");
        }

        renderEdit(result.phieu, result.thietBi, result.tinhTrangCap);
      })
      .catch((error) => {
        deviceBody.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center text-danger">
                        ${error.message}
                    </td>
                </tr>
            `;

        showToast(error.message, "danger");
      });
  });

  document
    .getElementById("editDeviceTableBody")
    ?.addEventListener("change", function (event) {
      if (event.target.classList.contains("edit-device-checkbox")) {
        updateEditSelectedCount();

        const error = document.getElementById("editError-MaTB");

        if (error) {
          error.textContent = "";
          error.classList.remove("d-block");
        }
      }
    });

  // CẬP NHẬT PHIẾU
  const editForm = document.querySelector("#editCapPhatForm");

  const editFields = {
    MaNV: document.getElementById("editMaNV"),
    TinhTrangCap: document.getElementById("editTinhTrangCap"),
    GhiChu: document.getElementById("editGhiChu"),
  };

  // Xử lý lỗi validation
  function handleEditErrors(errors = {}) {
    // Xóa lỗi cũ
    Object.keys(editFields)
      .concat("MaTB")
      .forEach((field) => {
        const input = editFields[field];
        const error = document.getElementById(`editError-${field}`);

        input?.classList.remove("is-invalid");

        if (field === "MaTB") {
          document
            .querySelectorAll(".edit-device-checkbox")
            .forEach((cb) => cb.classList.remove("is-invalid"));
        }

        if (error) {
          error.textContent = "";
          error.classList.remove("d-block");
        }
      });

    // Hiển thị lỗi mới
    Object.entries(errors).forEach(([field, message]) => {
      const input = editFields[field];
      const error = document.getElementById(`editError-${field}`);

      if (!error) return;

      error.textContent = Array.isArray(message) ? message.join(", ") : message;

      if (field === "MaTB") {
        document
          .querySelectorAll(".edit-device-checkbox")
          .forEach((cb) => cb.classList.add("is-invalid"));
        error.classList.add("d-block");
      } else {
        input?.classList.add("is-invalid");
      }
    });
  }

  // Xóa lỗi khi người dùng thay đổi dữ liệu
  editForm?.addEventListener("input", () => handleEditErrors());
  editForm?.addEventListener("change", () => handleEditErrors());

  // Kiểm tra dữ liệu trước khi mở modal xác nhận
  const btnConfirmEdit = document.getElementById("btnConfirmEdit");

  btnConfirmEdit?.addEventListener("click", function () {
    fetch(editForm.action, {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
        "X-Validate-Only": "true",
      },
      body: new FormData(editForm),
    })
      .then((response) =>
        response.json().then((result) => ({
          response,
          result,
        })),
      )
      .then(({ response, result }) => {
        if (response.status === 422 && result.errors) {
          handleEditErrors(result.errors);
          return;
        }

        if (!response.ok || !result.success) {
          showToast(result.message || "Dữ liệu không hợp lệ.", "danger");
          return;
        }
        const editModal = document.getElementById("editCapPhatModal");
        bootstrap.Modal.getOrCreateInstance(editModal).hide();

        bootstrap.Modal.getOrCreateInstance(
          document.getElementById("confirmEditCapPhatModal"),
        ).show();
      })
      .catch((error) => {
        console.error(error);
        showToast("Không thể kiểm tra dữ liệu.", "danger");
      });
  });

  const btnSubmitEdit = document.getElementById("btnSubmitEdit");

  btnSubmitEdit?.addEventListener("click", () => {
    fetch(editForm.action, {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
      body: new FormData(editForm),
    })
      .then((response) => {
        return response.json().then((result) => ({
          response,
          result,
        }));
      })
      .then(({ response, result }) => {
        if (response.status === 422 && result.errors) {
          handleEditErrors(result.errors);
          return;
        }

        if (!response.ok || !result.success) {
          showToast(
            result.message || "Không thể cập nhật phiếu cấp phát.",
            "danger",
          );
          return;
        }
        // Cập nhật thành công
        const confirmModal = document.getElementById("confirmEditCapPhatModal");

        bootstrap.Modal.getInstance(confirmModal)?.hide();

        editForm.reset();
        handleEditErrors();

        updateEditSelectedCount();
        loadCapPhat(1);
        showToast(result.message, "success");
      })
      .catch((error) => {
        showToast("Không thể kết nối đến máy chủ.", "danger");
      });
  });
  //XÁC NHẬN BÀN GIAO
  const handoverForm = document.getElementById("handoverCapPhatForm");
  tableBody.addEventListener("click", function (event) {
    const button = event.target.closest(
      '[data-bs-target="#banGiaoCapPhatModal"]',
    );

    if (!button) return;

    const id = button.dataset.id;

    const handoverForm = document.getElementById("handoverCapPhatForm");

    const phieu = capPhatData.find(
      (item) => String(item.MaPhieu) === String(id),
    );
    if (!phieu) {
      showToast("Không tìm thấy thông tin phiếu cấp phát.", "danger");
      return;
    }
    handoverForm.action = `${page.banGiaoUrl}/${id}`;

    document.getElementById("banGiaoMaPhieu").value = id;

    document.getElementById("banGiaoMaPhieuText").textContent = phieu.MaPhieu;

    document.getElementById("banGiaoNhanVien").textContent =
      phieu.HoTen || "---";

    document.getElementById("banGiaoNguoiCapPhat").textContent =
      phieu.TenNguoiCapPhat || "---";

    document.getElementById("banGiaoSoLuong").textContent =
      `${phieu.SoLuongThietBi || 0} thiết bị`;

    document.getElementById("banGiaoGhiChu").textContent =
      phieu.GhiChu || "Không có ghi chú";
  });
  const btnConfirmBanGiao = document.getElementById("btnConfirmBanGiao");
  const btnSubmitBanGiao = document.getElementById("btnSubmitBanGiao");
  const handoverModal = document.getElementById("banGiaoCapPhatModal");
  const confirmModal = document.getElementById("confirmBanGiaoModal");

  btnConfirmBanGiao?.addEventListener("click", function () {
    const maPhieu = document.getElementById("banGiaoMaPhieu").value;

    document.getElementById("confirmBanGiaoMaPhieu").textContent = maPhieu;

    bootstrap.Modal.getOrCreateInstance(handoverModal).hide();
    bootstrap.Modal.getOrCreateInstance(confirmModal).show();
  });
  btnSubmitBanGiao?.addEventListener("click", (event) => {
    fetch(handoverForm.action, {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
      body: new FormData(handoverForm),
    })
      .then((response) => {
        return response.json().then((result) => ({
          response,
          result,
        }));
      })
      .then(({ response, result }) => {
        if (!response.ok || !result.success) {
          showToast(result.message || "Không thể xác nhận bàn giao.", "danger");
          return;
        }
        const modalElement = document.getElementById("banGiaoCapPhatModal");

        bootstrap.Modal.getInstance(modalElement)?.hide();
        bootstrap.Modal.getOrCreateInstance(confirmModal)?.hide();
        handoverForm.reset();
        loadCapPhat(1);
        showToast(result.message, "success");
      })
      .catch((error) => {
        showToast("Không thể kết nối đến máy chủ.", "danger");
      });
  });

  // hủy phiếu cấp phát
  const cancelForm = document.getElementById("cancelCapPhatForm");
  const btnSubmitCancel = document.getElementById("btnSubmitCancel");
  tableBody.addEventListener("click", function (event) {
    const button = event.target.closest('[data-bs-target="#huyCapPhatModal"]');

    if (!button) return;

    const id = button.dataset.id;

    const phieu = capPhatData.find(
      (item) => String(item.MaPhieu) === String(id),
    );

    if (!phieu) {
      showToast("Không tìm thấy thông tin phiếu cấp phát.", "danger");
      return;
    }

    document.getElementById("cancelMaPhieu").value = id;

    document.getElementById("cancelMaPhieuText").textContent = phieu.MaPhieu;
  });
  cancelForm?.addEventListener("submit", function (event) {
    event.preventDefault();

    const id = document.getElementById("cancelMaPhieu").value;

    if (!id) {
      showToast("Mã phiếu không hợp lệ.", "danger");
      return;
    }

    fetch(`${page.huyUrl}/${id}`, {
      method: "POST",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
      body: new FormData(cancelForm),
    })
      .then((response) =>
        response.json().then((result) => ({
          response,
          result,
        })),
      )
      .then(({ response, result }) => {
        if (!response.ok || !result.success) {
          showToast(
            result.message || "Không thể hủy phiếu cấp phát.",
            "danger",
          );
          return;
        }

        const modalElement = document.getElementById("huyCapPhatModal");

        bootstrap.Modal.getInstance(modalElement)?.hide();

        cancelForm.reset();

        loadCapPhat(1);

        showToast(result.message, "success");
      })
      .catch((error) => {
        console.error(error);
        showToast("Không thể kết nối đến máy chủ.", "danger");
      });
  });

  // Thu hồi

  // THU HỒI THIẾT BỊ
  const thuHoiForm = document.getElementById("thuHoiForm");
  const thuHoiBody = document.getElementById("danhSachThietBiThuHoi");
  const checkAllThuHoi = document.getElementById("checkAllThuHoi");
  const thuHoiModal = document.getElementById("thuHoiCapPhatModal");
  const confirmThuHoiModal = document.getElementById("xacNhanThuHoiModal");
  const btnXacNhanThuHoi = document.getElementById("btnXacNhanThuHoi");

  let maPhieuThuHoi = null;
  let danhSachThuHoiTam = [];

  if (
    thuHoiForm &&
    thuHoiBody &&
    thuHoiModal &&
    confirmThuHoiModal &&
    btnXacNhanThuHoi
  ) {
    // Render thiết bị
    function renderThuHoi(data) {
      if (!data?.length) {
        return `<tr><td colspan="6" class="text-center">Không còn thiết bị cần thu hồi.</td></tr>`;
      }

      return data
        .map(
          (item) => `
        <tr data-id="${item.MaChiTiet}">
          <td><input type="checkbox" class="form-check-input check-thu-hoi" value="${item.MaChiTiet}"></td>
          <td>${item.MaTaiSan ?? "---"}</td>
          <td>${item.TenThietBi ?? "---"} ${item.ThuongHieu ?? ""} ${item.Model ?? ""}</td>
          <td>
            <select class="form-select form-select-sm trang-thai-thu-hoi" disabled>
              <option value="da_thu_hoi">Đã thu hồi</option>
              <option value="mat">Bị mất</option>
            </select>
            <div class="invalid-feedback error-trang-thai"></div>
          </td>
          <td>
            <input class="form-control form-control-sm tinh-trang-thu-hoi" maxlength="100" placeholder="Tình trạng..." disabled>
            <div class="invalid-feedback error-tinh-trang"></div>
          </td>
          <td>
            <input class="form-control form-control-sm ghi-chu-thu-hoi" maxlength="1000" placeholder="Ghi chú..." disabled>
            <div class="invalid-feedback error-ghi-chu"></div>
          </td>
        </tr>
      `,
        )
        .join("");
    }

    // Xóa lỗi
    function clearErrors() {
      thuHoiBody
        .querySelectorAll(".is-invalid")
        .forEach((el) => el.classList.remove("is-invalid"));
      thuHoiBody.querySelectorAll(".invalid-feedback").forEach((el) => {
        el.textContent = "";
        el.classList.remove("d-block");
      });
    }

    // Hiển thị lỗi
    function handleThuHoiErrors(errors = {}) {
      clearErrors();

      const fields = {
        TrangThaiThuHoi: [".trang-thai-thu-hoi", ".error-trang-thai"],
        TinhTrangThuHoi: [".tinh-trang-thu-hoi", ".error-tinh-trang"],
        GhiChuThuHoi: [".ghi-chu-thu-hoi", ".error-ghi-chu"],
      };

      Object.entries(errors).forEach(([key, message]) => {
        const match = key.match(/^(\d+)_(.+)$/);
        if (!match || !fields[match[2]]) return;

        const row = thuHoiBody.querySelector(`tr[data-id="${match[1]}"]`);
        if (!row) return;

        const [inputSelector, errorSelector] = fields[match[2]];
        const input = row.querySelector(inputSelector);
        const error = row.querySelector(errorSelector);

        input?.classList.add("is-invalid");
        error.textContent = Array.isArray(message)
          ? message.join(", ")
          : message;
        error.classList.add("d-block");
      });
    }

    // Cập nhật số lượng
    function updateCount() {
      const selected = thuHoiBody.querySelectorAll(".check-thu-hoi:checked");
      let daThuHoi = 0,
        biMat = 0;

      selected.forEach((cb) => {
        const status = cb
          .closest("tr")
          .querySelector(".trang-thai-thu-hoi").value;
        status === "mat" ? biMat++ : daThuHoi++;
      });

      document.getElementById("soLuongThuHoi").textContent = selected.length;
      document.getElementById("soLuongDaThuHoi").textContent = daThuHoi;
      document.getElementById("soLuongBiMat").textContent = biMat;

      checkAllThuHoi.checked =
        selected.length > 0 &&
        selected.length ===
          thuHoiBody.querySelectorAll(".check-thu-hoi").length;
    }

    // Mở modal và tải dữ liệu
    tableBody.addEventListener("click", (event) => {
      const button = event.target.closest(".btn-open-thu-hoi");
      if (!button) return;

      maPhieuThuHoi = button.dataset.id;
      danhSachThuHoiTam = [];

      fetch(`${page.getDataThuHoiUrl}/${maPhieuThuHoi}`, {
        headers: { "X-Requested-With": "XMLHttpRequest" },
      })
        .then(async (response) => {
          const result = await response.json();
          if (!response.ok || !result.success) throw new Error(result.message);
          return result;
        })
        .then((result) => {
          thuHoiForm.reset();
          clearErrors();
          thuHoiBody.innerHTML = renderThuHoi(result.chiTiet);
          updateCount();
          bootstrap.Modal.getOrCreateInstance(thuHoiModal).show();
        })
        .catch((error) => showToast(error.message, "danger"));
    });

    // Chọn thiết bị
    checkAllThuHoi.addEventListener("change", () => {
      thuHoiBody.querySelectorAll(".check-thu-hoi").forEach((cb) => {
        cb.checked = checkAllThuHoi.checked;
        cb.dispatchEvent(new Event("change", { bubbles: true }));
      });
    });

    thuHoiBody.addEventListener("change", (event) => {
      const row = event.target.closest("tr");
      if (!row) return;

      if (event.target.classList.contains("check-thu-hoi")) {
        row
          .querySelectorAll("select, input:not([type=checkbox])")
          .forEach((el) => {
            el.disabled = !event.target.checked;
          });
      }

      updateCount();
    });

    // Xóa lỗi khi nhập lại
    thuHoiBody.addEventListener("input", (event) => {
      const input = event.target;
      if (!input.matches(".tinh-trang-thu-hoi, .ghi-chu-thu-hoi")) return;

      input.classList.remove("is-invalid");
      input.nextElementSibling.textContent = "";
      input.nextElementSibling.classList.remove("d-block");
    });

    // Kiểm tra và mở modal xác nhận
    thuHoiForm.addEventListener("submit", (event) => {
      event.preventDefault();
      clearErrors();

      const selected = thuHoiBody.querySelectorAll(".check-thu-hoi:checked");
      if (!selected.length)
        return showToast("Vui lòng chọn thiết bị.", "warning");

      danhSachThuHoiTam = [];
      let valid = true;

      selected.forEach((cb) => {
        const row = cb.closest("tr");
        const trangThai = row.querySelector(".trang-thai-thu-hoi");
        const tinhTrang = row.querySelector(".tinh-trang-thu-hoi");
        const ghiChu = row.querySelector(".ghi-chu-thu-hoi");

        if (!tinhTrang.value.trim()) {
          tinhTrang.classList.add("is-invalid");
          tinhTrang.nextElementSibling.textContent =
            "Vui lòng nhập tình trạng.";
          tinhTrang.nextElementSibling.classList.add("d-block");
          valid = false;
        }

        if (ghiChu.value.length > 1000) {
          ghiChu.classList.add("is-invalid");
          ghiChu.nextElementSibling.textContent = "Ghi chú tối đa 1000 ký tự.";
          ghiChu.nextElementSibling.classList.add("d-block");
          valid = false;
        }

        danhSachThuHoiTam.push({
          MaChiTiet: cb.value,
          TrangThaiThuHoi: trangThai.value,
          TinhTrangThuHoi: tinhTrang.value.trim(),
          GhiChuThuHoi: ghiChu.value.trim(),
        });
      });

      if (!valid) return;

      const daThuHoi = danhSachThuHoiTam.filter(
        (x) => x.TrangThaiThuHoi === "da_thu_hoi",
      ).length;
      document.getElementById("xacNhanSoLuong").textContent =
        danhSachThuHoiTam.length;
      document.getElementById("xacNhanDaThuHoi").textContent = daThuHoi;
      document.getElementById("xacNhanBiMat").textContent =
        danhSachThuHoiTam.length - daThuHoi;

      bootstrap.Modal.getOrCreateInstance(confirmThuHoiModal).show();

      bootstrap.Modal.getInstance(thuHoiModal).hide();
    });

    // Gửi yêu cầu thu hồi
    btnXacNhanThuHoi.addEventListener("click", function () {
      if (!maPhieuThuHoi || danhSachThuHoiTam.length === 0) {
        showToast("Dữ liệu thu hồi không hợp lệ.", "warning");
        return;
      }

      const formData = new FormData();

      danhSachThuHoiTam.forEach((item, index) => {
        Object.entries(item).forEach(([key, value]) => {
          formData.append(`danhSachThuHoi[${index}][${key}]`, value);
        });
      });

      fetch(`${page.thuHoiUrl}/${maPhieuThuHoi}`, {
        method: "POST",
        headers: {
          "X-Requested-With": "XMLHttpRequest",
        },
        body: formData,
      })
        .then((response) => {
          return response.json().then((result) => ({
            response,
            result,
          }));
        })
        .then(({ response, result }) => {
          // Lỗi validation
          if (response.status === 422 && result.errors) {
            bootstrap.Modal.getOrCreateInstance(thuHoiModal).show();

            handleThuHoiErrors(result.errors);

            bootstrap.Modal.getInstance(confirmThuHoiModal)?.hide();
            return;
          }

          if (!response.ok || !result.success) {
            throw new Error(
              result.message || `Lỗi máy chủ (${response.status}).`,
            );
          }

          bootstrap.Modal.getInstance(confirmThuHoiModal)?.hide();

          danhSachThuHoiTam = [];
          maPhieuThuHoi = null;

          loadCapPhat(1);
          showToast(result.message, "success");
        })
        .catch((error) => {
          console.error("Lỗi thu hồi:", error);

          showToast(
            error.message || "Không thể kết nối đến máy chủ.",
            "danger",
          );
        });
    });
  }

  // Xuất EXCEL
  const btnExportExcel = document.getElementById("btnExportExcel");

  btnExportExcel?.addEventListener("click", function () {
    const exportUrl = btnExportExcel.dataset.url;
    const formData = filterForm ? new FormData(filterForm) : new FormData();
    const params = new URLSearchParams(formData);

    fetch(`${exportUrl}?${params.toString()}`, {
      method: "GET",
      headers: { "X-Requested-With": "XMLHttpRequest" },
    })
      .then((response) =>
        response.json().then((result) => ({ response, result })),
      )
      .then(async ({ response, result }) => {
        if (!response.ok || !result.success) {
          throw new Error(result.message || "Không thể xuất dữ liệu Excel.");
        }

        const statusList = {
          cho_ban_giao: "Chờ bàn giao",
          dang_su_dung: "Đang sử dụng",
          thu_hoi_mot_phan: "Thu hồi một phần",
          da_thu_hoi: "Đã thu hồi",
          da_huy: "Đã hủy",
        };

        const data = result.capPhat.map((item, index) => ({
          STT: index + 1,
          "Mã phiếu": `CP${String(item.MaPhieu).padStart(4, "0")}`,
          "Nhân viên nhận": item.HoTen || "",
          "Ngày cấp phát": item.NgayCapPhat
            ? new Date(item.NgayCapPhat.replace(" ", "T")).toLocaleString(
                "vi-VN",
              )
            : "Chưa cập nhật",
          "Số thiết bị": Number(item.SoLuongThietBi || 0),
          "Người cấp phát": item.TenNguoiCapPhat || "",
          "Trạng thái": statusList[item.TrangThai] || "Không xác định",
        }));

        const workbook = new ExcelJS.Workbook();
        workbook.creator = "Hệ thống quản lý thiết bị";

        const worksheet = workbook.addWorksheet("Danh sách cấp phát");

        // Tiêu đề báo cáo
        worksheet.mergeCells("A1:G1");
        worksheet.getCell("A1").value = "DANH SÁCH PHIẾU CẤP PHÁT THIẾT BỊ";

        worksheet.getCell("A1").font = {
          name: "Arial",
          size: 16,
          bold: true,
          color: { argb: "FFFFFFFF" },
        };
        worksheet.getCell("A1").fill = {
          type: "pattern",
          pattern: "solid",
          fgColor: { argb: "FF1F4E78" },
        };
        worksheet.getCell("A1").alignment = {
          horizontal: "center",
          vertical: "middle",
        };
        worksheet.getRow(1).height = 35;

        // Ngày xuất và tổng số phiếu
        worksheet.mergeCells("A2:G2");
        worksheet.getCell("A2").value =
          `Ngày xuất báo cáo: ${new Date().toLocaleString("vi-VN")}`;
        worksheet.getCell("A2").alignment = { horizontal: "right" };
        worksheet.getCell("A2").font = {
          name: "Arial",
          size: 10,
          italic: true,
          color: { argb: "FF666666" },
        };

        worksheet.mergeCells("A3:G3");
        worksheet.getCell("A3").value = `Tổng số phiếu: ${data.length}`;
        worksheet.getCell("A3").font = {
          name: "Arial",
          size: 11,
          bold: true,
          color: { argb: "FF1F4E78" },
        };

        // Tạo bảng dữ liệu
        const headers = Object.keys(
          data[0] || {
            STT: "",
            "Mã phiếu": "",
            "Nhân viên nhận": "",
            "Ngày cấp phát": "",
            "Số thiết bị": "",
            "Người cấp phát": "",
            "Trạng thái": "",
          },
        );

        const headerRow = worksheet.addRow(headers);
        headerRow.height = 28;

        headerRow.eachCell((cell) => {
          cell.font = {
            name: "Arial",
            size: 10,
            bold: true,
            color: { argb: "FFFFFFFF" },
          };
          cell.fill = {
            type: "pattern",
            pattern: "solid",
            fgColor: { argb: "FF4472C4" },
          };
          cell.alignment = {
            horizontal: "center",
            vertical: "middle",
            wrapText: true,
          };
          cell.border = {
            top: { style: "thin", color: { argb: "FFD9E2F3" } },
            bottom: { style: "thin", color: { argb: "FFD9E2F3" } },
            left: { style: "thin", color: { argb: "FFD9E2F3" } },
            right: { style: "thin", color: { argb: "FFD9E2F3" } },
          };
        });

        // Thêm dữ liệu và định dạng
        data.forEach((item, index) => {
          const row = worksheet.addRow(Object.values(item));
          row.height = 24;

          row.eachCell((cell) => {
            cell.font = {
              name: "Arial",
              size: 10,
              color: { argb: "FF333333" },
            };
            cell.alignment = { horizontal: "center", vertical: "middle" };
            cell.border = {
              top: { style: "thin", color: { argb: "FFD9E2F3" } },
              bottom: { style: "thin", color: { argb: "FFD9E2F3" } },
              left: { style: "thin", color: { argb: "FFD9E2F3" } },
              right: { style: "thin", color: { argb: "FFD9E2F3" } },
            };

            if (index % 2 === 1) {
              cell.fill = {
                type: "pattern",
                pattern: "solid",
                fgColor: { argb: "FFF2F6FC" },
              };
            }
          });

          // Tô màu trạng thái
          const statusCell = row.getCell(7);
          const colors = {
            "Chờ bàn giao": "FFFFF2CC",
            "Đang sử dụng": "FFD9EAD3",
            "Thu hồi một phần": "FFFCE4D6",
            "Đã thu hồi": "FFDDEBF7",
            "Đã hủy": "FFF4CCCC",
          };

          statusCell.fill = {
            type: "pattern",
            pattern: "solid",
            fgColor: { argb: colors[item["Trạng thái"]] || "FFE7E6E6" },
          };
          statusCell.font = { name: "Arial", size: 10, bold: true };
        });

        // Độ rộng các cột
        worksheet.columns = [
          { width: 8 },
          { width: 18 },
          { width: 28 },
          { width: 23 },
          { width: 15 },
          { width: 25 },
          { width: 23 },
        ];

        // Cố định tiêu đề bảng và bật bộ lọc
        worksheet.views = [{ state: "frozen", ySplit: 4 }];
        worksheet.autoFilter = `A4:G${Math.max(4, data.length + 4)}`;

        // Xuất file Excel
        const buffer = await workbook.xlsx.writeBuffer();
        const blob = new Blob([buffer], {
          type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
        });

        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = "Danh_sach_phieu_cap_phat.xlsx";
        link.click();

        URL.revokeObjectURL(url);

        showToast("Xuất Excel thành công.", "success");
      })
      .catch((error) => {
        console.error("Lỗi xuất Excel:", error);
        showToast(error.message || "Không thể xuất file Excel.", "danger");
      });
  });

  // XUẤT WORD DANH SÁCH PHIẾU CẤP PHÁT
  const btnExportWord = document.getElementById("btnExportWord");

  btnExportWord?.addEventListener("click", function () {
    const exportUrl = btnExportWord.dataset.url;
    const formData = filterForm ? new FormData(filterForm) : new FormData();
    const params = new URLSearchParams(formData);

    btnExportWord.disabled = true;

    fetch(`${exportUrl}?${params.toString()}`, {
      method: "GET",
      headers: {
        "X-Requested-With": "XMLHttpRequest",
      },
    })
      .then((response) =>
        response.json().then((result) => ({ response, result })),
      )
      .then(({ response, result }) => {
        if (!response.ok || !result.success) {
          throw new Error(result.message || "Không thể xuất dữ liệu Word.");
        }

        const {
          Document,
          Packer,
          Paragraph,
          TextRun,
          Table,
          TableRow,
          TableCell,
          WidthType,
          AlignmentType,
          BorderStyle,
          ShadingType,
        } = docx;

        const statusList = {
          cho_ban_giao: "Chờ bàn giao",
          dang_su_dung: "Đang sử dụng",
          thu_hoi_mot_phan: "Thu hồi một phần",
          da_thu_hoi: "Đã thu hồi",
          da_huy: "Đã hủy",
        };

        const data = result.capPhat.map((item, index) => ({
          stt: index + 1,
          maPhieu: `CP${String(item.MaPhieu).padStart(4, "0")}`,
          nhanVien: item.HoTen || "",
          ngayCapPhat: item.NgayCapPhat
            ? new Date(item.NgayCapPhat.replace(" ", "T")).toLocaleString(
                "vi-VN",
              )
            : "Chưa cập nhật",
          soLuong: Number(item.SoLuongThietBi || 0),
          nguoiCapPhat: item.TenNguoiCapPhat || "",
          trangThai: statusList[item.TrangThai] || "Không xác định",
        }));

        const border = {
          style: BorderStyle.SINGLE,
          size: 1,
          color: "B4C6E7",
        };

        const borders = {
          top: border,
          bottom: border,
          left: border,
          right: border,
        };

        // Header bảng
        const headers = [
          "STT",
          "Mã phiếu",
          "Nhân viên nhận",
          "Ngày cấp phát",
          "Số thiết bị",
          "Người cấp phát",
          "Trạng thái",
        ];

        const headerRow = new TableRow({
          tableHeader: true,
          children: headers.map(
            (text) =>
              new TableCell({
                width: { size: 100 / 7, type: WidthType.PERCENTAGE },
                shading: {
                  type: ShadingType.CLEAR,
                  fill: "4472C4",
                },
                borders,
                verticalAlign: "center",
                children: [
                  new Paragraph({
                    alignment: AlignmentType.CENTER,
                    children: [
                      new TextRun({
                        text,
                        bold: true,
                        color: "FFFFFF",
                        size: 18,
                      }),
                    ],
                  }),
                ],
              }),
          ),
        });

        // Dữ liệu bảng
        const rows = data.map((item, index) => {
          const values = [
            item.stt.toString(),
            item.maPhieu,
            item.nhanVien,
            item.ngayCapPhat,
            item.soLuong.toString(),
            item.nguoiCapPhat,
            item.trangThai,
          ];

          return new TableRow({
            children: values.map((value, colIndex) => {
              const statusColors = {
                "Chờ bàn giao": "FFF2CC",
                "Đang sử dụng": "D9EAD3",
                "Thu hồi một phần": "FCE4D6",
                "Đã thu hồi": "DDEBF7",
                "Đã hủy": "F4CCCC",
              };

              let fill = index % 2 === 0 ? "FFFFFF" : "F2F6FC";

              if (colIndex === 6) {
                fill = statusColors[item.trangThai] || "E7E6E6";
              }

              return new TableCell({
                borders,
                shading: {
                  type: ShadingType.CLEAR,
                  fill,
                },
                verticalAlign: "center",
                children: [
                  new Paragraph({
                    alignment: AlignmentType.CENTER,
                    children: [
                      new TextRun({
                        text: value,
                        size: 18,
                        bold: colIndex === 6,
                      }),
                    ],
                  }),
                ],
              });
            }),
          });
        });

        // Tạo tài liệu Word
        const wordDocument = new Document({
          creator: "Hệ thống quản lý thiết bị",
          title: "Danh sách phiếu cấp phát thiết bị",
          sections: [
            {
              properties: {
                page: {
                  size: {
                    orientation: "landscape",
                  },
                  margin: {
                    top: 700,
                    bottom: 700,
                    left: 500,
                    right: 500,
                  },
                },
              },
              children: [
                new Paragraph({
                  alignment: AlignmentType.CENTER,
                  spacing: { after: 200 },
                  children: [
                    new TextRun({
                      text: "DANH SÁCH PHIẾU CẤP PHÁT THIẾT BỊ",
                      bold: true,
                      size: 32,
                      color: "1F4E78",
                    }),
                  ],
                }),

                new Paragraph({
                  alignment: AlignmentType.RIGHT,
                  spacing: { after: 100 },
                  children: [
                    new TextRun({
                      text: `Ngày xuất báo cáo: ${new Date().toLocaleString("vi-VN")}`,
                      italic: true,
                      size: 20,
                      color: "666666",
                    }),
                  ],
                }),

                new Paragraph({
                  spacing: { after: 250 },
                  children: [
                    new TextRun({
                      text: `Tổng số phiếu: ${data.length}`,
                      bold: true,
                      size: 22,
                      color: "1F4E78",
                    }),
                  ],
                }),

                new Table({
                  width: {
                    size: 100,
                    type: WidthType.PERCENTAGE,
                  },
                  rows: [headerRow, ...rows],
                }),
              ],
            },
          ],
        });

        // Tạo và tải file Word
        return Packer.toBlob(wordDocument);
      })
      .then((blob) => {
        if (!blob) return;

        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");

        link.href = url;
        link.download = "Danh_sach_phieu_cap_phat.docx";

        document.body.appendChild(link);
        link.click();
        link.remove();

        URL.revokeObjectURL(url);

        showToast("Xuất Word thành công.", "success");
      })
      .catch((error) => {
        console.error("Lỗi xuất Word:", error);

        showToast(error.message || "Không thể xuất file Word.", "danger");
      })
      .finally(() => {
        btnExportWord.disabled = false;
      });
  });
});
