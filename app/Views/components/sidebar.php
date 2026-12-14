<?php
$currentPage = $currentPage ?? '';

$isDeviceMenuActive = in_array($currentPage, [
  'thiet-bi',
  'danh-muc',
  'nha-cung-cap'
]);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

  <!-- Brand -->
  <div class="sidebar-brand">
    <a href="<?= base_url('/') ?>" class="brand-link">
      <img
        src="<?= base_url('assets/images/AdminLTELogo.png') ?>"
        alt="Logo"
        class="brand-image opacity-75 shadow">

      <span class="brand-text fw-light">
        Device Manager
      </span>
    </a>
  </div>

  <!-- Sidebar Search -->
  <div class="sidebar-search" role="search">
    <label for="sidebar-search-input" class="visually-hidden">
      Lọc menu
    </label>

    <input
      type="search"
      id="sidebar-search-input"
      class="form-control form-control-sm"
      placeholder="Lọc menu..."
      autocomplete="off"
      data-lte-toggle="sidebar-search"
      data-lte-target="#navigation">

    <p
      class="fs-7 text-secondary mt-2 mb-0"
      data-lte-search-empty
      role="status"
      hidden>
      Không có mục phù hợp.
    </p>
  </div>

  <!-- Sidebar Menu -->
  <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Menu chính">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        data-accordion="false"
        id="navigation">

        <!-- Tổng quan -->
        <li class="nav-item">
          <a
            href="<?= base_url('/') ?>"
            class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Tổng quan</p>
          </a>
        </li>

        <!-- Quản lý thiết bị -->
        <li class="nav-header">
          QUẢN LÝ THIẾT BỊ
        </li>

        <li class="nav-item <?= $isDeviceMenuActive ? 'menu-open' : '' ?>">

          <!-- Menu cha -->
          <a
            href="#"
            class="nav-link <?= $isDeviceMenuActive ? 'active' : '' ?>">
            <i class="nav-icon bi bi-pc-display"></i>
            <p>
              Thiết bị
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>

          <ul class="nav nav-treeview">

            <!-- Danh sách thiết bị -->
            <li class="nav-item">
              <a
                href="<?= base_url('thiet-bi') ?>"
                class="nav-link <?= $currentPage === 'thiet-bi' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Danh sách thiết bị</p>
              </a>
            </li>

            <!-- Danh mục thiết bị -->
            <li class="nav-item">
              <a
                href="<?= base_url('danh-muc') ?>"
                class="nav-link <?= $currentPage === 'danh-muc' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Danh mục thiết bị</p>
              </a>
            </li>

            <!-- Nhà cung cấp -->
            <li class="nav-item">
              <a
                href="<?= base_url('nha-cung-cap') ?>"
                class="nav-link <?= $currentPage === 'nha-cung-cap' ? 'active' : '' ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Nhà cung cấp</p>
              </a>
            </li>

          </ul>
        </li>

        <!-- Quản lý nhân viên -->
        <li class="nav-header">
          QUẢN LÝ NHÂN VIÊN
        </li>

        <li class="nav-item">
          <a
            href="<?= base_url('nhan-vien') ?>"
            class="nav-link <?= $currentPage === 'nhan-vien' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-people"></i>
            <p>Nhân viên</p>
          </a>
        </li>

        <!-- Quản lý bảo trì -->
        <li class="nav-header">
          QUẢN LÝ BẢO TRÌ
        </li>

        <li class="nav-item">
          <a
            href="<?= base_url('bao-tri') ?>"
            class="nav-link <?= $currentPage === 'bao-tri' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-tools"></i>
            <p>Bảo trì thiết bị</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>