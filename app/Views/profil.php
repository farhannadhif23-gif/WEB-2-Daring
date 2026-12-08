<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <!-- Kolom Kiri: Kartu Profil & Keahlian -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url($mahasiswa['foto']) ?>"
                         alt="Foto Profil Mahasiswa">
                </div>

                <h3 class="profile-username text-center mt-2"><?= esc($mahasiswa['nama']) ?></h3>
                <p class="text-muted text-center">
                    <?= esc($mahasiswa['prodi']) ?><br>
                    <span class="badge badge-primary mt-1">NIM: <?= esc($mahasiswa['nim']) ?></span>
                </p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Status Kuliah</b>
                        <span class="float-right badge badge-success"><?= esc($mahasiswa['status']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Angkatan / Kelas</b>
                        <span class="float-right"><?= esc($mahasiswa['angkatan']) ?> / <?= esc($mahasiswa['kelas']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>IPK Kumulatif</b>
                        <span class="float-right font-weight-bold text-primary"><?= esc($mahasiswa['ipk']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Total SKS Tempuh</b>
                        <span class="float-right"><?= esc($mahasiswa['sks_tempuh']) ?> SKS</span>
                    </li>
                </ul>

                <a href="<?= base_url('/') ?>" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>

        <!-- Tentang Mahasiswa -->
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Tentang Mahasiswa</h3>
            </div>
            <div class="card-body">
                <strong><i class="fas fa-graduation-cap mr-1 text-primary"></i> Pendidikan</strong>
                <p class="text-muted">
                    S1 <?= esc($mahasiswa['prodi']) ?> &mdash; <?= esc($mahasiswa['fakultas']) ?>
                </p>
                <hr>

                <strong><i class="fas fa-map-marker-alt mr-1 text-primary"></i> Domisili</strong>
                <p class="text-muted"><?= esc($mahasiswa['alamat']) ?></p>
                <hr>

                <strong><i class="fas fa-code mr-1 text-primary"></i> Keahlian Teknis</strong>
                <div class="mt-2">
                    <?php foreach ($mahasiswa['keahlian'] as $skill): ?>
                        <span class="badge badge-soft-primary px-2 py-1 mr-1 mb-1"><?= esc($skill) ?></span>
                    <?php endforeach; ?>
                </div>
                <hr>

                <strong><i class="far fa-file-alt mr-1 text-primary"></i> Ringkasan</strong>
                <p class="text-muted mb-0"><?= esc($mahasiswa['bio']) ?></p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Detail Biodata, KRS, dan Riwayat Akademik -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link active" href="#kontak" data-toggle="tab">
                            <i class="fas fa-id-card mr-1"></i> Biodata &amp; Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#krs" data-toggle="tab">
                            <i class="fas fa-book-open mr-1"></i> KRS Semester <?= esc($mahasiswa['semester']) ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#riwayat" data-toggle="tab">
                            <i class="fas fa-chart-bar mr-1"></i> Riwayat IPS
                        </a>
                    </li>
                </ul>
            </div>

            <div class="card-body">
                <div class="tab-content">
                    <!-- Tab Biodata -->
                    <div class="active tab-pane" id="kontak">
                        <h5 class="mb-3 text-primary"><i class="fas fa-user mr-1"></i> Informasi Pribadi &amp; Akademik</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <tbody>
                                    <tr>
                                        <td class="info-list-label">Nomor Induk Mahasiswa (NIM)</td>
                                        <td><strong><?= esc($mahasiswa['nim']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Nama Lengkap</td>
                                        <td><?= esc($mahasiswa['nama']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Program Studi</td>
                                        <td><?= esc($mahasiswa['prodi']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Fakultas</td>
                                        <td><?= esc($mahasiswa['fakultas']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Semester / Kelas</td>
                                        <td>Semester <?= esc($mahasiswa['semester']) ?> &bull; Kelas <?= esc($mahasiswa['kelas']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Dosen Pembimbing Akademik</td>
                                        <td><?= esc($mahasiswa['dosen_wali']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Email Institusi</td>
                                        <td><a href="mailto:<?= esc($mahasiswa['email']) ?>"><?= esc($mahasiswa['email']) ?></a></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Nomor Telepon</td>
                                        <td><?= esc($mahasiswa['telepon']) ?></td>
                                    </tr>
                                    <tr>
                                        <td class="info-list-label">Alamat</td>
                                        <td><?= esc($mahasiswa['alamat']) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab KRS -->
                    <div class="tab-pane" id="krs">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0 text-primary"><i class="fas fa-list-alt mr-1"></i> Daftar Mata Kuliah Aktif</h5>
                            <span class="badge badge-primary p-2">Total: <?= esc($mahasiswa['sks_semester']) ?> SKS</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Mata Kuliah</th>
                                        <th class="text-center">SKS</th>
                                        <th>Dosen Pengampu</th>
                                        <th>Jadwal</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($mataKuliah as $mk): ?>
                                        <tr>
                                            <td><code><?= esc($mk['kode']) ?></code></td>
                                            <td class="font-weight-medium"><?= esc($mk['nama']) ?></td>
                                            <td class="text-center"><?= esc($mk['sks']) ?></td>
                                            <td><?= esc($mk['dosen']) ?></td>
                                            <td><small><?= esc($mk['jadwal']) ?></small></td>
                                            <td class="text-center">
                                                <span class="badge badge-soft-success px-2 py-1"><?= esc($mk['status']) ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab Riwayat Akademik -->
                    <div class="tab-pane" id="riwayat">
                        <h5 class="mb-3 text-primary"><i class="fas fa-trophy mr-1"></i> Rekap Indeks Prestasi per Semester</h5>
                        <?php foreach ($riwayatAkademik as $item): ?>
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <strong><?= esc($item['semester']) ?></strong>
                                    <span>
                                        IPS: <strong class="text-primary"><?= esc($item['ips']) ?></strong>
                                        &bull; <?= esc($item['sks']) ?> SKS
                                        <span class="badge badge-soft-primary ml-1"><?= esc($item['predikat']) ?></span>
                                    </span>
                                </div>
                                <div class="progress progress-sm">
                                    <div class="progress-bar bg-primary" style="width: <?= (int) $item['persen'] ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Otomatis aktifkan tab jika URL memiliki hash (#krs, #riwayat, #kontak)
    var hash = window.location.hash;
    if (hash) {
        var tabTrigger = document.querySelector('.nav-pills a[href="' + hash + '"]');
        if (tabTrigger && typeof $ !== 'undefined') {
            $(tabTrigger).tab('show');
        }
    }
});
</script>
<?= $this->endSection() ?>
