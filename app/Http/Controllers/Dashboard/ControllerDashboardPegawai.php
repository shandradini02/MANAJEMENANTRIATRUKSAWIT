<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;

class ControllerDashboardPegawai 
{
    /**
     * Dashboard Pegawai
     *
     * Untuk sementara dashboard menggunakan data dummy.
     * Tidak mengambil data dari database.
     */
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | DATA DUMMY DASHBOARD
        |--------------------------------------------------------------------------
        */

        $totalAntrian = 24;
        $menunggu = 8;
        $dipanggil = 5;
        $ditimbang = 4;
        $bongkar = 3;
        $selesai = 4;

        $totalSopir = 35;
        $totalTruk = 28;
        $totalTimbangan = 18;

        /*
        |--------------------------------------------------------------------------
        | DATA ANTRIAN DUMMY
        |--------------------------------------------------------------------------
        */

        $antrianTerbaru = collect([
            (object) [
                'nomor_antrian' => 'A-001',
                'nomor_polisi' => 'BL 8123 AA',
                'nama_sopir' => 'Budi Santoso',
                'lokasi' => 'Lokasi Timbangan 1',
                'status' => 'Menunggu',
                'jam' => '08:10',
            ],

            (object) [
                'nomor_antrian' => 'A-002',
                'nomor_polisi' => 'BL 8234 AB',
                'nama_sopir' => 'Andi Saputra',
                'lokasi' => 'Lokasi Timbangan 1',
                'status' => 'Dipanggil',
                'jam' => '08:25',
            ],

            (object) [
                'nomor_antrian' => 'A-003',
                'nomor_polisi' => 'BL 8345 AC',
                'nama_sopir' => 'Rahmat Hidayat',
                'lokasi' => 'Lokasi Timbangan 2',
                'status' => 'Ditimbang',
                'jam' => '08:40',
            ],

            (object) [
                'nomor_antrian' => 'A-004',
                'nomor_polisi' => 'BL 8456 AD',
                'nama_sopir' => 'Dedi Irawan',
                'lokasi' => 'Area Bongkar',
                'status' => 'Bongkar',
                'jam' => '09:05',
            ],

            (object) [
                'nomor_antrian' => 'A-005',
                'nomor_polisi' => 'BL 8567 AE',
                'nama_sopir' => 'Fajar Maulana',
                'lokasi' => 'Area Bongkar',
                'status' => 'Selesai',
                'jam' => '09:20',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA STATUS
        |--------------------------------------------------------------------------
        */

        $statusAntrian = [
            [
                'nama' => 'Menunggu',
                'jumlah' => $menunggu,
                'icon' => 'fas fa-clock',
                'class' => 'waiting',
            ],
            [
                'nama' => 'Dipanggil',
                'jumlah' => $dipanggil,
                'icon' => 'fas fa-bullhorn',
                'class' => 'called',
            ],
            [
                'nama' => 'Ditimbang',
                'jumlah' => $ditimbang,
                'icon' => 'fas fa-weight-hanging',
                'class' => 'weighed',
            ],
            [
                'nama' => 'Bongkar',
                'jumlah' => $bongkar,
                'icon' => 'fas fa-truck-loading',
                'class' => 'unloading',
            ],
            [
                'nama' => 'Selesai',
                'jumlah' => $selesai,
                'icon' => 'fas fa-check-circle',
                'class' => 'finished',
            ],
        ];

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'pegawai.dashboard.dashboardpegawai',
            compact(
                'totalAntrian',
                'menunggu',
                'dipanggil',
                'ditimbang',
                'bongkar',
                'selesai',
                'totalSopir',
                'totalTruk',
                'totalTimbangan',
                'antrianTerbaru',
                'statusAntrian'
            )
        );
    }
}