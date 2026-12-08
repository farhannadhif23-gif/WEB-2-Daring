<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $mahasiswa  = $this->getMahasiswaData();
        $mataKuliah = $this->getMataKuliahAktif();

        $data = [
            'title'      => 'Dashboard',
            'pageTitle'  => 'Dashboard Akademik',
            'activeMenu' => 'dashboard',
            'breadcrumb' => [
                ['label' => 'Dashboard'],
            ],
            'mahasiswa'  => $mahasiswa,
            'mataKuliah' => $mataKuliah,
            'statistik'  => [
                'jumlah_mk'    => count($mataKuliah),
                'sks_semester' => $mahasiswa['sks_semester'],
                'ipk'          => $mahasiswa['ipk'],
                'kehadiran'    => $mahasiswa['kehadiran'],
            ],
            'tugasTerdekat' => [
                [
                    'judul'    => 'Integrasi Template AdminLTE di CodeIgniter 4',
                    'mk'       => 'Pemrograman Web 2',
                    'tenggat'  => 'Minggu Ini',
                    'progress' => 100,
                    'status'   => 'Selesai',
                    'badge'    => 'badge-success',
                ],
                [
                    'judul'    => 'Normalisasi & Indexing Database Transaksi',
                    'mk'       => 'Basis Data Lanjut',
                    'tenggat'  => '3 Hari Lagi',
                    'progress' => 75,
                    'status'   => 'Proses',
                    'badge'    => 'badge-primary',
                ],
                [
                    'judul'    => 'Pembuatan Use Case & Activity Diagram',
                    'mk'       => 'Analisis & Perancangan Sistem',
                    'tenggat'  => '5 Hari Lagi',
                    'progress' => 45,
                    'status'   => 'Berjalan',
                    'badge'    => 'badge-warning',
                ],
                [
                    'judul'    => 'Wireframe & Evaluasi Heuristik UI',
                    'mk'       => 'Interaksi Manusia & Komputer',
                    'tenggat'  => '7 Hari Lagi',
                    'progress' => 30,
                    'status'   => 'Direncanakan',
                    'badge'    => 'badge-info',
                ],
            ],
            'riwayatIps' => [
                'labels' => ['Semester 1', 'Semester 2', 'Semester 3 (Target)'],
                'values' => [3.78, 3.85, 3.92],
            ],
        ];

        return view('dashboard', $data);
    }
}
