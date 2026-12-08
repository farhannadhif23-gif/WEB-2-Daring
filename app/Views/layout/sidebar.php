<?php
$activeMenu = $activeMenu ?? 'dashboard';
$mahasiswa  = $mahasiswa ?? [
    'nama' => 'Mahasiswa Informatika',
    'nim'  => '25.230.0014',
    'foto' => 'assets/img/avatar5.png',
];
?>
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('/') ?>" class="brand-link">
        <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="Logo AdminLTE" class="brand-image img-circle elevation-3" style="opacity: .9">
        <span class="brand-text font-weight-light">CI4 <strong>AdminLTE</strong></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex align-items-center">
            <div class="image">
                <img src="<?= base_url($mahasiswa['foto']) ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="<?= base_url('profil') ?>" class="d-block"><?= esc($mahasiswa['nama']) ?></a>
                <small class="text-muted">NIM: <?= esc($mahasiswa['nim']) ?></small>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">MENU UTAMA</li>

                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>" class="nav-link <?= $activeMenu === 'profil' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>

                <li class="nav-header">AKADEMIK</li>

                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>" class="nav-link">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>
                            Statistik Studi
                            <span class="right badge badge-info">Smt 3</span>
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>#krs" class="nav-link">
                        <i class="nav-icon fas fa-book-open"></i>
                        <p>Mata Kuliah Aktif</p>
                    </a>
                </li>

                <li class="nav-header">SISTEM</li>

                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>#kontak" class="nav-link">
                        <i class="nav-icon fas fa-id-badge"></i>
                        <p>Biodata &amp; Kontak</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
