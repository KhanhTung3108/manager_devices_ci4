<!DOCTYPE html>
<html lang="vi">
<?= $this->include('components/head') ?>


<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

  <div class="app-wrapper">

    <!-- Navbar -->
    <?= $this->include('components/navbar') ?>

    <!-- Sidebar -->
    <?= $this->include('components/sidebar') ?>

    <!-- Main Content -->
    <main class="app-main">
      <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer -->
    <?= $this->include('components/footer') ?>

  </div>
  <?= $this->include('components/toast') ?>

  <?= $this->include('components/scripts') ?>
  <script src="https://cdn.jsdelivr.net/npm/exceljs@4.4.0/dist/exceljs.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/docx@8.5.0/build/index.umd.js"></script>

</body>

</html>