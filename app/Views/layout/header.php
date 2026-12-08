<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard') ?> | CI4 Portal Mahasiswa</title>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome-free/css/all.min.css') ?>">
    <!-- OverlayScrollbars -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/overlayScrollbars/css/OverlayScrollbars.min.css') ?>">
    <!-- Theme style (AdminLTE Bootstrap) -->
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <!-- Custom Style -->
    <link rel="stylesheet" href="<?= base_url('assets/css/custom.css') ?>">

    <?= $this->renderSection('styles') ?>
</head>
