<nav class="app-header navbar navbar-expand bg-body">
  <div class="container-fluid">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link"
          data-lte-toggle="sidebar"
          href="#"
          role="button"
          aria-label="Ẩn hoặc hiện Sidebar">
          <i class="bi bi-list"></i>
        </a>
      </li>
      <li class="nav-item d-none d-md-block">
        <a href="<?= base_url('/') ?>" class="nav-link">
          Trang chủ
        </a>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto">
      <!-- Fullscreen -->
      <li class="nav-item">
        <a class="nav-link"
          href="#"
          data-lte-toggle="fullscreen"
          aria-label="Toàn màn hình">
          <i data-lte-icon="maximize"
            class="bi bi-arrows-fullscreen"></i>
          <i data-lte-icon="minimize"
            class="bi bi-fullscreen-exit d-none"></i>
        </a>
      </li>

      <!-- Theme Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link"
          href="#"
          id="bd-theme"
          data-bs-toggle="dropdown"
          aria-expanded="false">
          <i class="bi bi-sun-fill" data-lte-theme-icon="light"></i>
          <i class="bi bi-moon-fill d-none" data-lte-theme-icon="dark"></i>
          <i class="bi bi-circle-half d-none" data-lte-theme-icon="auto"></i>
        </a>

        <ul class="dropdown-menu dropdown-menu-end"
          aria-labelledby="bd-theme">
          <li>
            <button class="dropdown-item"
              type="button"
              data-bs-theme-value="light">
              <i class="bi bi-sun-fill me-2"></i>
              Sáng
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>

          <li>
            <button class="dropdown-item"
              type="button"
              data-bs-theme-value="dark">
              <i class="bi bi-moon-fill me-2"></i>
              Tối
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>

          <li>
            <button class="dropdown-item"
              type="button"
              data-bs-theme-value="auto">
              <i class="bi bi-circle-half me-2"></i>
              Tự động
              <i class="bi bi-check-lg ms-auto d-none"></i>
            </button>
          </li>
        </ul>
      </li>

      <!-- User Menu -->
      <li class="nav-item dropdown user-menu">
        <a href="#"
          class="nav-link dropdown-toggle"
          data-bs-toggle="dropdown">

          <img src="<?= base_url('assets/images/monky.jpg') ?>"
            class="user-image rounded-circle shadow"
            alt="Người dùng">

          <span class="d-none d-xl-inline">
            <?= esc(session()->get('HoTen')) ?>
          </span>
        </a>

        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">

          <li class="user-header text-bg-primary">
            <img src="<?= base_url('assets/images/monky.jpg') ?>"
              class="rounded-circle shadow"
              alt="Người dùng">

            <!-- Thông tin tài khoản -->
            <p>
              <?= esc(session()->get('HoTen')) ?>

              <small>
                <?= session()->get('Role') === 'admin'
                  ? 'Quản trị viên'
                  : 'Nhân viên' ?>
              </small>
            </p>
          </li>

          <li class="user-footer">
            <a href="<?= base_url('ho-so') ?>" class="btn btn-outline-secondary">
              Hồ sơ
            </a>

            <a href="<?= base_url('logout') ?>"
              class="btn btn-outline-danger float-end">
              Đăng xuất
            </a>
          </li>

        </ul>
      </li>

    </ul>
  </div>
</nav>