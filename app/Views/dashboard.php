<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Info Stat Boxes -->
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= esc($statistik['jumlah_mk']) ?></h3>
                <p>Mata Kuliah Aktif</p>
            </div>
            <div class="icon">
                <i class="fas fa-book"></i>
            </div>
            <a href="<?= base_url('profil') ?>#krs" class="small-box-footer">
                Lihat KRS <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= esc($statistik['sks_semester']) ?> <sup style="font-size: 18px">SKS</sup></h3>
                <p>Beban Studi Semester <?= esc($mahasiswa['semester']) ?></p>
            </div>
            <div class="icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Detail Akademik <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3><?= esc($statistik['ipk']) ?></h3>
                <p>Indeks Prestasi Kumulatif</p>
            </div>
            <div class="icon">
                <i class="fas fa-award"></i>
            </div>
            <a href="<?= base_url('profil') ?>#riwayat" class="small-box-footer">
                Riwayat IPS <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= esc($statistik['kehadiran']) ?></h3>
                <p>Rata-rata Kehadiran</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <a href="<?= base_url('profil') ?>" class="small-box-footer">
                Profil Mahasiswa <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>
<!-- /.row -->

<!-- Main Row: Chart & Quick Profile -->
<div class="row">
    <div class="col-lg-8">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-area mr-1 text-primary"></i>
                    Perkembangan Indeks Prestasi Semester (IPS)
                </h3>
                <div class="card-tools">
                    <span class="badge badge-soft-primary px-2 py-1">Skala 4.00</span>
                </div>
            </div>
            <div class="card-body">
                <div style="height: 270px;">
                    <canvas id="ipsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= base_url($mahasiswa['foto']) ?>"
                         alt="Foto Profil Mahasiswa">
                </div>
                <h3 class="profile-username text-center mt-2"><?= esc($mahasiswa['nama']) ?></h3>
                <p class="text-muted text-center mb-3">
                    NIM: <?= esc($mahasiswa['nim']) ?><br>
                    <?= esc($mahasiswa['prodi']) ?> &mdash; Kelas <?= esc($mahasiswa['kelas']) ?>
                </p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item">
                        <b>Status</b>
                        <span class="float-right badge badge-success"><?= esc($mahasiswa['status']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Semester</b>
                        <span class="float-right">Semester <?= esc($mahasiswa['semester']) ?></span>
                    </li>
                    <li class="list-group-item">
                        <b>Total SKS Tempuh</b>
                        <span class="float-right"><?= esc($mahasiswa['sks_tempuh']) ?> SKS</span>
                    </li>
                </ul>

                <a href="<?= base_url('profil') ?>" class="btn btn-primary btn-block">
                    <i class="fas fa-user-graduate mr-1"></i> Buka Profil Lengkap
                </a>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

<!-- Tugas & Progres Perkuliahan -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-transparent">
                <h3 class="card-title">
                    <i class="fas fa-tasks mr-1 text-primary"></i>
                    Progres Tugas Perkuliahan Semester <?= esc($mahasiswa['semester']) ?>
                </h3>
                <div class="card-tools">
                    <span class="badge badge-info"><?= count($tugasTerdekat) ?> Tugas</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover m-0">
                        <thead>
                            <tr>
                                <th style="width: 5%">#</th>
                                <th>Judul Tugas</th>
                                <th>Mata Kuliah</th>
                                <th style="width: 20%">Progres</th>
                                <th>Tenggat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tugasTerdekat as $index => $tugas): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td class="font-weight-medium"><?= esc($tugas['judul']) ?></td>
                                    <td><?= esc($tugas['mk']) ?></td>
                                    <td>
                                        <div class="progress progress-xs">
                                            <div class="progress-bar bg-primary" style="width: <?= (int) $tugas['progress'] ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= (int) $tugas['progress'] ?>% selesai</small>
                                    </td>
                                    <td><?= esc($tugas['tenggat']) ?></td>
                                    <td>
                                        <span class="badge <?= esc($tugas['badge']) ?>"><?= esc($tugas['status']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('ipsChart');
    if (!ctx || typeof Chart === 'undefined') {
        return;
    }

    new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: <?= json_encode($riwayatIps['labels']) ?>,
            datasets: [{
                label: 'Indeks Prestasi Semester (IPS)',
                data: <?= json_encode($riwayatIps['values']) ?>,
                borderColor: '#2c7be5',
                backgroundColor: 'rgba(44, 123, 229, 0.14)',
                borderWidth: 3,
                pointBackgroundColor: '#1f4e79',
                pointRadius: 5,
                fill: true,
                lineTension: 0.3
            }]
        },
        options: {
            maintainAspectRatio: false,
            legend: {
                display: true,
                position: 'top'
            },
            scales: {
                yAxes: [{
                    ticks: {
                        min: 3.0,
                        max: 4.0,
                        stepSize: 0.2
                    }
                }]
            }
        }
    });
});
</script>
<?= $this->endSection() ?>
