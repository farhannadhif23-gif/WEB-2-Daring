<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 */
abstract class BaseController extends Controller
{
    /**
     * Helpers that will be loaded automatically upon class instantiation.
     *
     * @var list<string>
     */
    protected $helpers = ['url'];

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Data mahasiswa terpusat untuk digunakan di layout (topbar/sidebar) dan halaman dinamis.
     *
     * @return array<string, mixed>
     */
    protected function getMahasiswaData(): array
    {
        return [
            'nim'           => '25.230.0014',
            'nama'          => 'Mahasiswa SI (25.230.0014)',
            'prodi'         => 'Sistem Informasi',
            'fakultas'      => 'Fakultas Teknologi Informasi',
            'semester'      => 3,
            'angkatan'      => '2025',
            'kelas'         => '3P41',
            'status'        => 'Aktif',
            'ipk'           => '3.85',
            'sks_tempuh'    => 62,
            'sks_semester'  => 22,
            'kehadiran'     => '96%',
            'dosen_wali'    => 'Dr. Budi Santoso, M.Kom.',
            'email'         => '25.230.0014@mhs.kampus.ac.id',
            'telepon'       => '+62 812-3456-7890',
            'alamat'        => 'Pekalongan, Jawa Tengah, Indonesia',
            'foto'          => 'assets/img/avatar5.png',
            'keahlian'      => ['PHP', 'CodeIgniter 4', 'Bootstrap / AdminLTE', 'MySQL', 'HTML5 & CSS3', 'Git'],
            'bio'           => 'Mahasiswa aktif Semester 3 Program Studi Sistem Informasi yang sedang mendalami pengembangan aplikasi web berbasis framework CodeIgniter 4 dan arsitektur MVC.',
        ];
    }

    /**
     * Daftar mata kuliah aktif semester berjalan.
     *
     * @return list<array<string, mixed>>
     */
    protected function getMataKuliahAktif(): array
    {
        return [
            [
                'kode'   => 'SI301',
                'nama'   => 'Pemrograman Web 2',
                'sks'    => 4,
                'dosen'  => 'Rizky Hidayat, M.Kom.',
                'jadwal' => 'Senin, 08:00 - 11:20',
                'status' => 'Aktif',
            ],
            [
                'kode'   => 'SI302',
                'nama'   => 'Basis Data Lanjut',
                'sks'    => 3,
                'dosen'  => 'Siti Rahmawati, M.T.',
                'jadwal' => 'Selasa, 10:00 - 12:30',
                'status' => 'Aktif',
            ],
            [
                'kode'   => 'SI303',
                'nama'   => 'Analisis & Perancangan Sistem',
                'sks'    => 4,
                'dosen'  => 'Dr. Budi Santoso, M.Kom.',
                'jadwal' => 'Rabu, 08:00 - 11:20',
                'status' => 'Aktif',
            ],
            [
                'kode'   => 'SI304',
                'nama'   => 'Jaringan Komputer',
                'sks'    => 3,
                'dosen'  => 'Ahmad Fauzi, M.Cs.',
                'jadwal' => 'Kamis, 13:00 - 15:30',
                'status' => 'Aktif',
            ],
            [
                'kode'   => 'SI305',
                'nama'   => 'Interaksi Manusia & Komputer',
                'sks'    => 3,
                'dosen'  => 'Dewi Lestari, M.Kom.',
                'jadwal' => 'Jumat, 08:00 - 10:30',
                'status' => 'Aktif',
            ],
            [
                'kode'   => 'SI306',
                'nama'   => 'Struktur Data & Algoritma',
                'sks'    => 5,
                'dosen'  => 'Hendra Wijaya, M.T.',
                'jadwal' => 'Jumat, 13:00 - 16:20',
                'status' => 'Aktif',
            ],
        ];
    }
}
