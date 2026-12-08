<?php
$activeMenu = $activeMenu ?? 'dashboard';
$mahasiswa  = $mahasiswa ?? [
    'nama'  => 'Mahasiswa Informatika',
    'nim'   => '25.230.0014',
    'prodi' => 'Sistem Informasi',
    'foto'  => 'assets/img/avatar5.png',
];
?>
<!-- Navbar (Topbar) -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle Sidebar">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link <?= $activeMenu === 'dashboard' ? 'active font-weight-bold text-primary' : '' ?>">
                Dashboard
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('profil') ?>" class="nav-link <?= $activeMenu === 'profil' ? 'active font-weight-bold text-primary' : '' ?>">
                Profil Mahasiswa
            </a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#" aria-label="Notifikasi">
                <i class="far fa-bell"></i>
                <span class="badge badge-warning navbar-badge">2</span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item dropdown-header">2 Pemberitahuan Akademik</span>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url('/') ?>" class="dropdown-item">
                    <i class="fas fa-code mr-2 text-primary"></i> Tugas Pemrograman Web 2
                    <span class="float-right text-muted text-sm">Aktif</span>
                </a>
                <div class="dropdown-divider"></div>
                <a href="<?= base_url('profil') ?>" class="dropdown-item">
                    <i class="fas fa-user-check mr-2 text-success"></i> Data KRS Semester 3 Terverifikasi
                    <span class="float-right text-muted text-sm">Hari ini</span>
                </a>
            </div>
        </li>

        <!-- Fullscreen Toggle -->
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button" aria-label="Layar Penuh">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>

        <!-- User Profile Dropdown -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="<?= base_url($mahasiswa['foto']) ?>" class="user-image img-circle elevation-2" alt="Foto Profil">
                <span class="d-none d-md-inline"><?= esc($mahasiswa['nama']) ?></span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary">
                    <img src="<?= base_url($mahasiswa['foto']) ?>" class="img-circle elevation-2" alt="Foto Profil">
                    <p>
                        <?= esc($mahasiswa['nama']) ?>
                        <small>NIM: <?= esc($mahasiswa['nim']) ?> &bull; <?= esc($mahasiswa['prodi']) ?></small>
                    </p>
                </li>
                <li class="user-footer">
                    <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-flat btn-sm">
                        <i class="fas fa-id-card mr-1"></i> Lihat Profil
                    </a>
                    <a href="<?= base_url('/') ?>" class="btn btn-default btn-flat btn-sm float-right">
                        <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
<!-- /.navbar -->
