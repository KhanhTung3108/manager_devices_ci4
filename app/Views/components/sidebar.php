<?php
$currentPage = $currentPage ?? '';

$role = session()->get('Role');
$isAdmin = $role === 'admin';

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
      <span class="brand-text fw-light">Device Manager</span>
    </a>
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

        <?php if ($isAdmin): ?>

          <!-- Quản lý thiết bị: Admin và Super Admin -->
          <li class="nav-header">QUẢN LÝ THIẾT BỊ</li>

          <li class="nav-item <?= $isDeviceMenuActive ? 'menu-open' : '' ?>">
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
              <li class="nav-item">
                <a
                  href="<?= base_url('thiet-bi') ?>"
                  class="nav-link <?= $currentPage === 'thiet-bi' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Danh sách thiết bị</p>
                </a>
              </li>

              <li class="nav-item">
                <a
                  href="<?= base_url('danh-muc') ?>"
                  class="nav-link <?= $currentPage === 'danh-muc' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-circle"></i>
                  <p>Danh mục thiết bị</p>
                </a>
              </li>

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
          <!-- Quản lý cấp phát -->
          <li class="nav-header">QUẢN LÝ CẤP PHÁT</li>

          <li class="nav-item">
            <a
              href="<?= base_url('cap-phat') ?>"
              class="nav-link <?= $currentPage === 'cap-phat' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-arrow-left-right"></i>
              <p>Cấp phát & Thu hồi</p>
            </a>
          </li>
          <!-- Quản lý nhân viên -->
          <li class="nav-header">QUẢN LÝ NHÂN VIÊN</li>

          <li class="nav-item">
            <a
              href="<?= base_url('nhan-vien') ?>"
              class="nav-link <?= $currentPage === 'nhan-vien' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-people"></i>
              <p>Nhân viên</p>
            </a>
          </li>

          <!-- Quản lý tài khoản -->
          <li class="nav-item">
            <a
              href="<?= base_url('tai-khoan') ?>"
              class="nav-link <?= $currentPage === 'tai-khoan' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-person-lock"></i>
              <p>Quản lý tài khoản</p>
            </a>
          </li>

        <?php else: ?>

          <!-- Nhân viên: Chỉ xem danh sách thiết bị -->
          <li class="nav-header">THIẾT BỊ</li>

          <li class="nav-item">
            <a
              href="<?= base_url('thiet-bi') ?>"
              class="nav-link <?= $currentPage === 'thiet-bi' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-pc-display"></i>
              <p>Danh sách thiết bị</p>
            </a>
          </li>

        <?php endif; ?>

        <!-- Bảo trì: Tất cả tài khoản -->
        <li class="nav-header">QUẢN LÝ BẢO TRÌ</li>

        <li class="nav-item">
          <a
            href="<?= base_url('bao-tri') ?>"
            class="nav-link <?= $currentPage === 'bao-tri' ? 'active' : '' ?>">
            <i class="nav-icon bi bi-tools"></i>
            <p>Bảo trì thiết bị</p>
          </a>
        </li>

        <?php if ($isAdmin): ?>

          <!-- Xử lý bảo trì -->
          <li class="nav-item">
            <a
              href="<?= base_url('xu-ly-bao-tri') ?>"
              class="nav-link <?= $currentPage === 'xu-ly-bao-tri' ? 'active' : '' ?>">
              <i class="nav-icon bi bi-clipboard-check"></i>
              <p>Xử lý bảo trì</p>
            </a>
          </li>

        <?php endif; ?>

      </ul>
    </nav>
  </div>
</aside>