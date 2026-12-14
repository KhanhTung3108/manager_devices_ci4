<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Content Header -->
<div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h3 class="mb-0">Tổng quan</h3>
      </div>

      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-end">
          <li class="breadcrumb-item active">Tổng quan</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<!-- Content -->
<div class="app-content">
  <div class="container-fluid">
    <div class="row">

      <!-- Tổng thiết bị -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3>0</h3>
            <p>Tổng thiết bị</p>
          </div>

          <i class="small-box-icon bi bi-pc-display"></i>

          <a href="#" class="small-box-footer">
            Xem chi tiết
            <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị sẵn sàng -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3>0</h3>
            <p>Thiết bị đang có sẵn</p>
          </div>

          <i class="small-box-icon bi bi-check-circle"></i>

          <a href="#" class="small-box-footer">
            Xem chi tiết
            <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị bảo trì -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-white text-bg-warning">
          <div class="inner">
            <h3>0</h3>
            <p>Đang bảo trì</p>
          </div>

          <i class="small-box-icon bi bi-tools"></i>

          <a href="#" class="small-box-footer">
            Xem chi tiết
            <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị hỏng -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
          <div class="inner">
            <h3>0</h3>
            <p>Thiết bị hỏng</p>
          </div>

          <i class="small-box-icon bi bi-exclamation-triangle"></i>

          <a href="#" class="small-box-footer">
            Xem chi tiết
            <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị đã thanh lý -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-secondary">
          <div class="inner">
            <h3>0</h3>
            <p>Đã thanh lý</p>
          </div>

          <i class="small-box-icon bi bi-archive"></i>

          <a href="#" class="small-box-footer">
            Xem chi tiết
            <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

    </div>
  </div>
</div>

<?= $this->endSection() ?>