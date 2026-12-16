<?php

use Illuminate\Support\Facades\Route;

// Landing Page
use App\Http\Controllers\Landing\ControllerLanding;

// Authentication
use App\Http\Controllers\Auth\ControllerAuthUser;
use App\Http\Controllers\Auth\ControllerLogout;

// Dashboard
use App\Http\Controllers\Dashboard\ControllerDashboardAdmin;
use App\Http\Controllers\Dashboard\ControllerDashboardPegawai;

// Master
use App\Http\Controllers\Master\ControllerSopir;
use App\Http\Controllers\Master\ControllerSopirPegawai;
use App\Http\Controllers\Master\ControllerUser;
use App\Http\Controllers\Master\ControllerTruk;

// Transaksi
use App\Http\Controllers\Transaksi\ControllerAntrian;
use App\Http\Controllers\Transaksi\ControllerBongkar;
use App\Http\Controllers\Transaksi\ControllerTimbangan;

// Laporan
use App\Http\Controllers\Laporan\ControllerLaporan;


/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', [ControllerLanding::class, 'home'])
    ->name('landing.home');

Route::get('/tentang', [ControllerLanding::class, 'tentang'])
    ->name('landing.tentang');

Route::get('/layanan', [ControllerLanding::class, 'layanan'])
    ->name('landing.layanan');

Route::get('/kontak', [ControllerLanding::class, 'kontak'])
    ->name('landing.kontak');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [ControllerAuthUser::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [ControllerAuthUser::class, 'login'])
        ->name('login.process');

});


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [ControllerLogout::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [
            ControllerDashboardAdmin::class,
            'index'
        ])->name('dashboard');


        // CRUD Sopir khusus Admin
        Route::resource('sopir', ControllerSopir::class);


        // Informasi Sistem
        Route::get('/informasi-sistem', function () {
            return view('admin.informasi.index');
        })->name('informasi.index');


        // CRUD Akun
        Route::resource('akun', ControllerUser::class);

    });


/*
|--------------------------------------------------------------------------
| PEGAWAI
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'pegawai'])
    ->prefix('pegawai')
    ->name('pegawai.')
    ->group(function () {

        // Dashboard Pegawai
        Route::get('/dashboard', [
            ControllerDashboardPegawai::class,
            'index'
        ])->name('dashboard');


        // CRUD Sopir khusus Pegawai
        Route::resource('sopir', ControllerSopirPegawai::class);


        // CRUD Truk
        Route::resource('truk', ControllerTruk::class);


        // CRUD Antrian
        Route::resource('antrian', ControllerAntrian::class);


        // CRUD Timbangan
        Route::resource('timbangan', ControllerTimbangan::class);


        // CRUD Bongkar
        Route::resource('bongkar', ControllerBongkar::class);

        // Laporan
        Route::get('/laporan', [
            ControllerLaporan::class,
            'index'
        ])->name('laporan.index');

        Route::get('/laporan/cetak', [
            ControllerLaporan::class,
            'cetak'
        ])->name('laporan.cetak');

    });