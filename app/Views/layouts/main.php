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

</body>

</html>