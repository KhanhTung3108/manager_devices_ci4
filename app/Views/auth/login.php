<?php
$errors = session()->getFlashdata('validationErrors') ?? [];
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng nhập | Device Management</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(90deg, #00d2ff 0%, #3a47d5 100%);
    }

    .login-card {
      width: 390px;
      background: rgba(255, 255, 255, .12);
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, .2) !important;
      box-shadow: 0 20px 50px rgba(0, 0, 0, .2);
    }

    .login-input {
      background: rgba(255, 255, 255, .2);
      border: 1px solid rgba(255, 255, 255, .15);
      color: white;
    }

    .login-input::placeholder {
      color: rgba(255, 255, 255, .65);
    }

    .login-input:focus {
      background: rgba(255, 255, 255, .3);
      color: white;
      box-shadow: 0 0 0 3px rgba(255, 255, 255, .15);
      border-color: rgba(255, 255, 255, .5);
    }

    .login-input.is-invalid {
      border-color: red;
      background-image: none;
    }

    .login-input.is-invalid:focus {
      box-shadow: 0 0 0 3px rgba(255, 107, 107, .2);
    }

    .login-input:-webkit-autofill,
    .login-input:-webkit-autofill:hover,
    .login-input:-webkit-autofill:focus {
      -webkit-text-fill-color: white;
      transition: background-color 9999s ease-in-out 0s;
    }

    .invalid-feedback {
      color: red;
      font-size: 12px;
    }

    .login-btn {
      transition: .25s;
    }

    .login-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, .15);
    }
  </style>
</head>

<body>

  <?= $this->include('components/toast') ?>

  <main class="d-flex align-items-center justify-content-center min-vh-100 p-3">

    <div class="card login-card border-0 text-white rounded-4">

      <div class="card-body p-4 p-md-5">

        <div class="text-center mb-4">
          <div class="mb-3">
            <i class="bi bi-pc-display-horizontal fs-1"></i>
          </div>

          <h1 class="fs-3 fw-bold mb-1">
            Device Management
          </h1>

          <p class="text-white-50 small mb-0">
            Hệ thống quản lý thiết bị nội bộ
          </p>
        </div>

        <h2 class="fs-5 fw-semibold mb-4 text-center">
          Đăng nhập tài khoản
        </h2>

        <form action="<?= base_url('login') ?>" method="post">

          <?= csrf_field() ?>

          <!-- Tên đăng nhập -->
          <div class="mb-3">

            <label for="username" class="form-label small">
              Tên đăng nhập <span class="text-danger">*</span>
            </label>

            <div class="input-group">
              <span class="input-group-text bg-white bg-opacity-25 border-0 text-white">
                <i class="bi bi-person"></i>
              </span>

              <input
                type="text"
                class="form-control login-input <?= isset($errors['UserName']) ? 'is-invalid' : '' ?>"
                id="username"
                name="UserName"
                placeholder="Nhập tên đăng nhập"
                autocomplete="username"
                value="<?= esc(old('UserName') ?? '') ?>">
            </div>

            <?php if (isset($errors['UserName'])): ?>
              <div class="invalid-feedback d-block">
                <?= esc($errors['UserName']) ?>
              </div>
            <?php endif; ?>

          </div>

          <!-- Mật khẩu -->
          <div class="mb-4">

            <label for="password" class="form-label small">
              Mật khẩu <span class="text-danger">*</span>
            </label>

            <div class="input-group">
              <span class="input-group-text bg-white bg-opacity-25 border-0 text-white">
                <i class="bi bi-lock"></i>
              </span>

              <input
                type="password"
                class="form-control login-input <?= isset($errors['PassWord']) ? 'is-invalid' : '' ?>"
                id="password"
                name="PassWord"
                placeholder="Nhập mật khẩu"
                autocomplete="current-password">

              <button
                class="btn btn-outline-light border-0"
                type="button"
                id="togglePassword">

                <i class="bi bi-eye" id="eyeIcon"></i>

              </button>
            </div>

            <?php if (isset($errors['PassWord'])): ?>
              <div class="invalid-feedback d-block">
                <?= esc($errors['PassWord']) ?>
              </div>
            <?php endif; ?>

          </div>

          <!-- Nút đăng nhập -->
          <button
            class="btn btn-light w-100 fw-semibold py-2 login-btn"
            type="submit">

            <i class="bi bi-box-arrow-in-right me-2"></i>
            Đăng nhập

          </button>

        </form>

        <p class="text-center small mt-4 mb-0 text-white-50">
          <i class="bi bi-shield-lock me-1"></i>
          Secure Device Management System
        </p>

      </div>
    </div>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Hiện / ẩn mật khẩu
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function() {
      const isPassword = password.type === 'password';

      password.type = isPassword ? 'text' : 'password';

      eyeIcon.classList.toggle('bi-eye');
      eyeIcon.classList.toggle('bi-eye-slash');
    });

    // Hiển thị Toast
    document.addEventListener('DOMContentLoaded', function() {
      const toastElement = document.getElementById('liveToast');

      if (toastElement) {
        const toast = new bootstrap.Toast(toastElement, {
          autohide: true,
          delay: 4000
        });

        toast.show();
      }
    });
  </script>

</body>

</html>