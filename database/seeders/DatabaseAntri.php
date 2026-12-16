<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Sopir;
use App\Models\Truk;
use App\Models\Lokasi;
use App\Models\Antrian;
use App\Models\Timbangan;
use App\Models\Bongkar;

class DatabaseAntri extends Seeder
{
    /**
     * Seed database aplikasi Manajemen Antrian Truk Sawit.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | USER ADMIN
        |--------------------------------------------------------------------------
        */

        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'foto' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | USER PEGAWAI
        |--------------------------------------------------------------------------
        */

        $pegawai = User::create([
            'name' => 'Pegawai',
            'email' => 'pegawai@gmail.com',
            'password' => Hash::make('pegawai123'),
            'role' => 'pegawai',
            'foto' => null,
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA SOPIR
        |--------------------------------------------------------------------------
        */

        $sopir1 = Sopir::create([
            'nik' => '1101010101010001',
            'nama' => 'Budi Santoso',
            'no_hp' => '081234567890',
            'alamat' => 'Aceh Tamiang',
            'foto' => null,
            'status' => 'aktif',
        ]);

        $sopir2 = Sopir::create([
            'nik' => '1101010101010002',
            'nama' => 'Andi Saputra',
            'no_hp' => '081234567891',
            'alamat' => 'Kuala Simpang',
            'foto' => null,
            'status' => 'aktif',
        ]);

        $sopir3 = Sopir::create([
            'nik' => '1101010101010003',
            'nama' => 'Rizky Maulana',
            'no_hp' => '081234567892',
            'alamat' => 'Karang Baru',
            'foto' => null,
            'status' => 'aktif',
        ]);

        $sopir4 = Sopir::create([
            'nik' => '1101010101010004',
            'nama' => 'Dedi Irawan',
            'no_hp' => '081234567893',
            'alamat' => 'Seruway',
            'foto' => null,
            'status' => 'aktif',
        ]);

        $sopir5 = Sopir::create([
            'nik' => '1101010101010005',
            'nama' => 'Fajar Ramadhan',
            'no_hp' => '081234567894',
            'alamat' => 'Manyak Payed',
            'foto' => null,
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA TRUK
        |--------------------------------------------------------------------------
        */

        $truk1 = Truk::create([
            'nomor_polisi' => 'BL 8012 AB',
            'nomor_lambung' => 'TRK-001',
            'jenis_truk' => 'Dump Truck',
            'kapasitas' => 10.00,
            'sopir_id' => $sopir1->id,
            'status' => 'aktif',
        ]);

        $truk2 = Truk::create([
            'nomor_polisi' => 'BL 8023 AC',
            'nomor_lambung' => 'TRK-002',
            'jenis_truk' => 'Dump Truck',
            'kapasitas' => 12.00,
            'sopir_id' => $sopir2->id,
            'status' => 'aktif',
        ]);

        $truk3 = Truk::create([
            'nomor_polisi' => 'BL 8034 AD',
            'nomor_lambung' => 'TRK-003',
            'jenis_truk' => 'Colt Diesel',
            'kapasitas' => 8.00,
            'sopir_id' => $sopir3->id,
            'status' => 'aktif',
        ]);

        $truk4 = Truk::create([
            'nomor_polisi' => 'BL 8045 AE',
            'nomor_lambung' => 'TRK-004',
            'jenis_truk' => 'Dump Truck',
            'kapasitas' => 15.00,
            'sopir_id' => $sopir4->id,
            'status' => 'aktif',
        ]);

        $truk5 = Truk::create([
            'nomor_polisi' => 'BL 8056 AF',
            'nomor_lambung' => 'TRK-005',
            'jenis_truk' => 'Truck Bak',
            'kapasitas' => 10.00,
            'sopir_id' => $sopir5->id,
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA LOKASI
        |--------------------------------------------------------------------------
        */

        $lokasiTimbang = Lokasi::create([
            'nama_lokasi' => 'Area Timbangan',
            'alamat' => 'PT Truk Sawit',
            'keterangan' => 'Lokasi untuk proses penimbangan truk sawit.',
            'status' => 'aktif',
        ]);

        $lokasiBongkar1 = Lokasi::create([
            'nama_lokasi' => 'Area Bongkar 1',
            'alamat' => 'PT Truk Sawit',
            'keterangan' => 'Lokasi utama untuk proses bongkar sawit.',
            'status' => 'aktif',
        ]);

        $lokasiBongkar2 = Lokasi::create([
            'nama_lokasi' => 'Area Bongkar 2',
            'alamat' => 'PT Truk Sawit',
            'keterangan' => 'Lokasi kedua untuk proses bongkar sawit.',
            'status' => 'aktif',
        ]);

        $lokasiParkir = Lokasi::create([
            'nama_lokasi' => 'Area Parkir Truk',
            'alamat' => 'PT Truk Sawit',
            'keterangan' => 'Lokasi menunggu truk sebelum dipanggil.',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA ANTRIAN
        |--------------------------------------------------------------------------
        */

        $antrian1 = Antrian::create([
            'nomor_antrian' => 'A001',
            'sopir_id' => $sopir1->id,
            'truk_id' => $truk1->id,
            'lokasi_id' => $lokasiParkir->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => '08:00:00',
            'status' => 'selesai',
            'keterangan' => 'Antrian pertama.',
        ]);

        $antrian2 = Antrian::create([
            'nomor_antrian' => 'A002',
            'sopir_id' => $sopir2->id,
            'truk_id' => $truk2->id,
            'lokasi_id' => $lokasiTimbang->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => '08:20:00',
            'status' => 'ditimbang',
            'keterangan' => 'Menunggu proses bongkar.',
        ]);

        $antrian3 = Antrian::create([
            'nomor_antrian' => 'A003',
            'sopir_id' => $sopir3->id,
            'truk_id' => $truk3->id,
            'lokasi_id' => $lokasiBongkar1->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => '08:45:00',
            'status' => 'bongkar',
            'keterangan' => 'Sedang melakukan proses bongkar.',
        ]);

        $antrian4 = Antrian::create([
            'nomor_antrian' => 'A004',
            'sopir_id' => $sopir4->id,
            'truk_id' => $truk4->id,
            'lokasi_id' => $lokasiParkir->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => '09:10:00',
            'status' => 'dipanggil',
            'keterangan' => 'Truk dipanggil menuju timbangan.',
        ]);

        $antrian5 = Antrian::create([
            'nomor_antrian' => 'A005',
            'sopir_id' => $sopir5->id,
            'truk_id' => $truk5->id,
            'lokasi_id' => $lokasiParkir->id,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => '09:30:00',
            'status' => 'menunggu',
            'keterangan' => 'Menunggu giliran.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA TIMBANGAN
        |--------------------------------------------------------------------------
        */

        Timbangan::create([
            'antrian_id' => $antrian1->id,
            'berat_masuk' => 18500,
            'berat_keluar' => 8500,
            'berat_bersih' => 10000,
            'tanggal_timbang' => now()->toDateString(),
            'jam_timbang' => '08:15:00',
            'petugas_id' => $pegawai->id,
            'keterangan' => 'Penimbangan selesai.',
        ]);

        Timbangan::create([
            'antrian_id' => $antrian2->id,
            'berat_masuk' => 21000,
            'berat_keluar' => 9000,
            'berat_bersih' => 12000,
            'tanggal_timbang' => now()->toDateString(),
            'jam_timbang' => '08:35:00',
            'petugas_id' => $pegawai->id,
            'keterangan' => 'Penimbangan selesai.',
        ]);

        Timbangan::create([
            'antrian_id' => $antrian3->id,
            'berat_masuk' => 16500,
            'berat_keluar' => 8500,
            'berat_bersih' => 8000,
            'tanggal_timbang' => now()->toDateString(),
            'jam_timbang' => '09:00:00',
            'petugas_id' => $pegawai->id,
            'keterangan' => 'Penimbangan selesai.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | DATA BONGKAR
        |--------------------------------------------------------------------------
        */

        Bongkar::create([
            'antrian_id' => $antrian1->id,
            'lokasi_id' => $lokasiBongkar1->id,
            'tanggal_bongkar' => now()->toDateString(),
            'jam_mulai' => '08:20:00',
            'jam_selesai' => '08:45:00',
            'status' => 'selesai',
            'keterangan' => 'Proses bongkar selesai.',
            'petugas_id' => $pegawai->id,
        ]);

        Bongkar::create([
            'antrian_id' => $antrian2->id,
            'lokasi_id' => $lokasiBongkar2->id,
            'tanggal_bongkar' => now()->toDateString(),
            'jam_mulai' => '08:45:00',
            'jam_selesai' => null,
            'status' => 'proses',
            'keterangan' => 'Proses bongkar sedang berlangsung.',
            'petugas_id' => $pegawai->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | INFORMASI SEEDER
        |--------------------------------------------------------------------------
        */

        $this->command->info('');
        $this->command->info('==============================================');
        $this->command->info(' DATABASE ANTRIAN TRUK SAWIT');
        $this->command->info(' SEEDER BERHASIL DIJALANKAN');
        $this->command->info('==============================================');
        $this->command->info('');
        $this->command->info('LOGIN ADMIN');
        $this->command->info('Email    : admin@gmail.com');
        $this->command->info('Password : admin123');
        $this->command->info('');
        $this->command->info('LOGIN PEGAWAI');
        $this->command->info('Email    : pegawai@gmail.com');
        $this->command->info('Password : pegawai123');
        $this->command->info('');
        $this->command->info('Data yang dibuat:');
        $this->command->info('- 2 User');
        $this->command->info('- 5 Sopir');
        $this->command->info('- 5 Truk');
        $this->command->info('- 4 Lokasi');
        $this->command->info('- 5 Antrian');
        $this->command->info('- 3 Timbangan');
        $this->command->info('- 2 Data Bongkar');
        $this->command->info('');
        $this->command->info('==============================================');
    }
}