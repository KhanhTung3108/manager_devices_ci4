<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
/**
 * @var int $tongThietBi
 * @var int $thietBiCoSan
 * @var int $thietBiBaoTri
 * @var int $baoTriChoDuyet
 * @var int $baoTriDangXuLy
 * @var int $baoTriHoanThanh
 */

$isAdmin = session()->get('Role') === 'admin';
?>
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

<div class="app-content">
  <div class="container-fluid">
    <div class="row">

      <!-- Tổng thiết bị -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
          <div class="inner">
            <h3><?= (int) ($tongThietBi) ?></h3>
            <p>Tổng thiết bị</p>
          </div>
          <i class="small-box-icon bi bi-pc-display"></i>
          <a href="<?= base_url('thiet-bi') ?>" class="small-box-footer">
            Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị có sẵn -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
          <div class="inner">
            <h3><?= (int) ($thietBiCoSan) ?></h3>
            <p>Thiết bị đang có sẵn</p>
          </div>
          <i class="small-box-icon bi bi-check-circle"></i>
          <a href="<?= base_url('thiet-bi') ?>" class="small-box-footer">
            Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>

      <!-- Thiết bị bảo trì -->
      <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning text-white">
          <div class="inner">
            <h3><?= (int) ($thietBiBaoTri) ?></h3>
            <p>Thiết bị đang bảo trì</p>
          </div>
          <i class="small-box-icon bi bi-tools"></i>
          <a href="<?= base_url('bao-tri') ?>" class="small-box-footer">
            Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
          </a>
        </div>
      </div>
      <?php if ($isAdmin): ?>
        <!-- Phiếu chờ duyệt -->
        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-info">
            <div class="inner">
              <h3><?= (int) ($baoTriChoDuyet) ?></h3>
              <p>Phiếu bảo trì chờ duyệt</p>
            </div>
            <i class="small-box-icon bi bi-hourglass-split"></i>
            <a href="<?= base_url('xu-ly-bao-tri') ?>" class="small-box-footer">
              Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

        <!-- Phiếu đang xử lý -->
        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-secondary">
            <div class="inner">
              <h3><?= (int) ($baoTriDangXuLy) ?></h3>
              <p>Phiếu bảo trì đang xử lý</p>
            </div>
            <i class="small-box-icon bi bi-gear"></i>
            <a href="<?= base_url('xu-ly-bao-tri') ?>" class="small-box-footer">
              Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

        <!-- Phiếu đã hoàn thành -->
        <div class="col-lg-3 col-6">
          <div class="small-box text-bg-dark">
            <div class="inner">
              <h3><?= (int) ($baoTriHoanThanh) ?></h3>
              <p>Phiếu bảo trì đã hoàn thành</p>
            </div>
            <i class="small-box-icon bi bi-check2-all"></i>
            <a href="<?= base_url('bao-tri') ?>" class="small-box-footer">
              Xem chi tiết <i class="bi bi-arrow-right-circle"></i>
            </a>
          </div>
        </div>

    </div>
  </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>