@extends('layouts.applanding')

@section('title', 'Beranda | Manajemen Antrian Truk Sawit')

@section('content')

<!-- =========================================================
     HERO
========================================================= -->

<section class="hero-section">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-7 hero-content">

                <div class="hero-badge">

                    <i class="fas fa-check-circle"></i>

                    SISTEM INFORMASI OPERASIONAL

                </div>


                <h1 class="hero-title">

                    Manajemen Antrian
                    <span>Truk Sawit</span>

                </h1>


                <p class="hero-description">

                    Kelola proses kedatangan truk,
                    antrian, penimbangan hingga proses
                    bongkar secara lebih terstruktur,
                    cepat dan terdokumentasi.

                </p>


                <div>

                    <a href="{{ route('landing.layanan') }}"
                       class="btn btn-hero-primary">

                        <i class="fas fa-th-large mr-2"></i>

                        Lihat Layanan

                    </a>


                    <a href="{{ route('landing.tentang') }}"
                       class="btn btn-hero-outline">

                        Tentang Sistem

                        <i class="fas fa-arrow-right ml-2"></i>

                    </a>

                </div>


                <div class="hero-statistics">

                    <div class="hero-stat">

                        <div class="hero-stat-icon">
                            <i class="fas fa-truck"></i>
                        </div>

                        <div>

                            <strong>Data Truk</strong>

                            <small>
                                Terorganisir
                            </small>

                        </div>

                    </div>


                    <div class="hero-stat">

                        <div class="hero-stat-icon">
                            <i class="fas fa-list-ol"></i>
                        </div>

                        <div>

                            <strong>Antrian</strong>

                            <small>
                                Terstruktur
                            </small>

                        </div>

                    </div>


                    <div class="hero-stat">

                        <div class="hero-stat-icon">
                            <i class="fas fa-cogs"></i>
                        </div>

                        <div>

                            <strong>Operasional</strong>

                            <small>
                                Terkelola
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            <!-- DASHBOARD PREVIEW -->

            <div class="col-lg-5 d-none d-lg-block">

                <div class="dashboard-preview">

                    <div class="preview-header">

                        <div>

                            <strong>
                                Antrian Truk
                            </strong>

                            <small>
                                Sistem Monitoring
                            </small>

                        </div>

                        <div class="preview-online">

                            <i class="fas fa-circle"></i>
                            Online

                        </div>

                    </div>


                    <div class="preview-body">

                        <div class="queue-box">

                            <small>
                                NOMOR ANTRIAN
                            </small>

                            <strong>
                                A-001
                            </strong>

                        </div>


                        <div class="preview-info">

                            <div class="preview-info-box">

                                <small>
                                    Kendaraan
                                </small>

                                <strong>
                                    TRUK SAWIT
                                </strong>

                            </div>


                            <div class="preview-info-box">

                                <small>
                                    Status
                                </small>

                                <strong class="status-menunggu">
                                    Menunggu
                                </strong>

                            </div>

                        </div>


                        <div class="preview-progress">

                            <div class="preview-progress-title">

                                <span>
                                    Proses Antrian
                                </span>

                                <strong>
                                    65%
                                </strong>

                            </div>

                            <div class="progress">

                                <div class="progress-bar bg-success"
                                     style="width:65%">
                                </div>

                            </div>

                        </div>


                        <div class="preview-flow">

                            <div class="flow-item active">

                                <i class="fas fa-user-check"></i>

                                Registrasi

                            </div>


                            <div class="flow-item">

                                <i class="fas fa-list-ol"></i>

                                Antrian

                            </div>


                            <div class="flow-item">

                                <i class="fas fa-weight"></i>

                                Timbang

                            </div>


                            <div class="flow-item">

                                <i class="fas fa-box-open"></i>

                                Bongkar

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     INTRO
========================================================= -->

<section class="section-space">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-5 mb-lg-0">

                <div class="section-label">
                    TENTANG SISTEM
                </div>

                <h2 class="section-title">

                    Satu Sistem untuk
                    <span>Berbagai Proses</span>

                </h2>

                <p class="section-text">

                    Sistem Manajemen Antrian Truk Sawit
                    dirancang untuk membantu petugas
                    mengelola aktivitas kendaraan mulai
                    dari kendaraan datang hingga proses
                    bongkar selesai.

                </p>

                <p class="section-text">

                    Setiap proses dapat dicatat secara
                    terstruktur sehingga informasi
                    operasional lebih mudah dikelola
                    dan dipantau.

                </p>


                <a href="{{ route('landing.tentang') }}"
                   class="btn btn-success">

                    Pelajari Selengkapnya

                    <i class="fas fa-arrow-right ml-2"></i>

                </a>

            </div>


            <div class="col-lg-6">

                <div class="process-card">

                    <div class="process-header">

                        <div class="process-icon">
                            <i class="fas fa-project-diagram"></i>
                        </div>

                        <div>

                            <h5>
                                Alur Operasional
                            </h5>

                            <small>
                                Proses kendaraan
                            </small>

                        </div>

                    </div>


                    <div class="process-step">

                        <div class="process-number">
                            01
                        </div>

                        <div>

                            <h6>
                                Kedatangan
                            </h6>

                            <p>
                                Kendaraan melakukan registrasi.
                            </p>

                        </div>

                    </div>


                    <div class="process-step">

                        <div class="process-number">
                            02
                        </div>

                        <div>

                            <h6>
                                Antrian
                            </h6>

                            <p>
                                Kendaraan mendapatkan nomor antrian.
                            </p>

                        </div>

                    </div>


                    <div class="process-step">

                        <div class="process-number">
                            03
                        </div>

                        <div>

                            <h6>
                                Timbangan
                            </h6>

                            <p>
                                Data penimbangan kendaraan dicatat.
                            </p>

                        </div>

                    </div>


                    <div class="process-step">

                        <div class="process-number">
                            04
                        </div>

                        <div>

                            <h6>
                                Bongkar
                            </h6>

                            <p>
                                Kendaraan menuju lokasi bongkar.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- =========================================================
     FEATURES
========================================================= -->

<section class="section-space features-section">

    <div class="container">

        <div class="text-center mb-4">

            <div class="section-label">
                FITUR UTAMA
            </div>

            <h2 class="section-title">

                Semua yang Dibutuhkan
                <span>dalam Satu Sistem</span>

            </h2>

            <p class="section-text mx-auto"
               style="max-width:650px;">

                Sistem menyediakan modul untuk
                mendukung kegiatan operasional
                kendaraan dan pengelolaan antrian.

            </p>

        </div>


        <div class="row">

            @php

                $features = [

                    [
                        'icon' => 'fas fa-list-ol',
                        'title' => 'Manajemen Antrian',
                        'text' => 'Mengelola nomor dan urutan kendaraan yang masuk ke area operasional.'
                    ],

                    [
                        'icon' => 'fas fa-user-tie',
                        'title' => 'Data Sopir',
                        'text' => 'Mencatat dan mengelola informasi sopir kendaraan.'
                    ],

                    [
                        'icon' => 'fas fa-truck',
                        'title' => 'Data Truk',
                        'text' => 'Mengelola informasi kendaraan yang digunakan.'
                    ],

                    [
                        'icon' => 'fas fa-weight',
                        'title' => 'Penimbangan',
                        'text' => 'Mencatat proses dan hasil penimbangan kendaraan.'
                    ],

                    [
                        'icon' => 'fas fa-box-open',
                        'title' => 'Proses Bongkar',
                        'text' => 'Mengelola proses kendaraan pada lokasi bongkar.'
                    ],

                    [
                        'icon' => 'fas fa-chart-bar',
                        'title' => 'Laporan',
                        'text' => 'Menyediakan informasi kegiatan operasional.'
                    ]

                ];

            @endphp


            @foreach($features as $feature)

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="feature-card">

                        <div class="feature-icon">

                            <i class="{{ $feature['icon'] }}"></i>

                        </div>

                        <h5>
                            {{ $feature['title'] }}
                        </h5>

                        <p>
                            {{ $feature['text'] }}
                        </p>

                        <a href="{{ route('landing.layanan') }}">

                            Selengkapnya

                            <i class="fas fa-arrow-right ml-1"></i>

                        </a>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>


<!-- =========================================================
     CTA
========================================================= -->

<section class="cta-section">

    <div class="container">

        <div class="cta-box">

            <div>

                <small>
                    SISTEM INFORMASI
                </small>

                <h2>
                    Kelola Antrian Truk Secara Lebih Terstruktur
                </h2>

                <p>
                    Sistem membantu mendukung kegiatan
                    operasional dan pencatatan kendaraan.
                </p>

            </div>


            <div>

                <a href="{{ route('login') }}"
                   class="btn btn-cta">

                    <i class="fas fa-sign-in-alt mr-2"></i>

                    Masuk Sistem

                </a>

            </div>

        </div>

    </div>

</section>

@endsection