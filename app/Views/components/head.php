<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="color-scheme" content="light dark">

  <title><?= esc($pageTitle ?? 'Device Manager') ?></title>

  <!-- AdminLTE Theme Initialization -->
  <script>
    (() => {
      'use strict';

      const root = document.documentElement;

      if (root.getAttribute('data-lte-color-mode') === 'off') {
        return;
      }

      const STORAGE_KEY = 'lte-theme';
      let stored = null;

      try {
        stored = localStorage.getItem(STORAGE_KEY);
      } catch (error) {}

      const authored = root.getAttribute('data-bs-theme');
      let resolved = 'light';

      if (stored === 'dark' || stored === 'light') {
        resolved = stored;
      } else if (authored === 'dark' || authored === 'light') {
        resolved = authored;
      } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        resolved = 'dark';
      }

      root.setAttribute('data-bs-theme', resolved);
      root.style.colorScheme = resolved;

      if (resolved !== authored) {
        root.setAttribute('data-lte-theme-resolved', '');
      }
    })();
  </script>

  <!-- Google Font -->
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css">

  <!-- OverlayScrollbars CSS -->
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css">

  <!-- Bootstrap Icons -->
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

  <!-- AdminLTE CSS -->
  <link rel="stylesheet"
    href="<?= base_url('assets/css/adminlte.min.css') ?>">

  <!-- Custom CSS -->
  <link rel="stylesheet"
    href="<?= base_url('assets/css/style.css') ?>">
</head>