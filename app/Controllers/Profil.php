<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        $mahasiswa  = $this->getMahasiswaData();
        $mataKuliah = $this->getMataKuliahAktif();

        $data = [
            'title'      => 'Profil Mahasiswa',
            'pageTitle'  => 'Profil Mahasiswa',
            'activeMenu' => 'profil',
            'breadcrumb' => [
                ['label' => 'Dashboard', 'url' => base_url('/')],
                ['label' => 'Profil Mahasiswa'],
            ],
            'mahasiswa'  => $mahasiswa,
            'mataKuliah' => $mataKuliah,
            'riwayatAkademik' => [
                [
                    'semester' => 'Semester 1 (2025/2026 Ganjil)',
                    'sks'      => 20,
                    'ips'      => '3.78',
                    'persen'   => 94,
                    'predikat' => 'Sangat Memuaskan',
                ],
                [
                    'semester' => 'Semester 2 (2025/2026 Genap)',
                    'sks'      => 20,
                    'ips'      => '3.85',
                    'persen'   => 96,
                    'predikat' => 'Dengan Pujian',
                ],
                [
                    'semester' => 'Semester 3 (2026/2027 Ganjil)',
                    'sks'      => 22,
                    'ips'      => 'Sedang Berjalan',
                    'persen'   => 70,
                    'predikat' => 'Aktif',
                ],
            ],
        ];

        return view('profil', $data);
    }
}
