@extends('layouts.applanding')

@section('title', 'Layanan | Manajemen Antrian Truk Sawit')

@section('content')

<section class="page-header">

    <div class="container">

        <small>
            LAYANAN SISTEM
        </small>

        <h1>
            Fitur & Layanan
        </h1>

        <p>
            Fitur yang mendukung kegiatan
            pengelolaan antrian dan operasional kendaraan.
        </p>

    </div>

</section>


<section class="section-space">

    <div class="container">

        <div class="row">

            @php

                $services = [

                    [
                        'icon' => 'fas fa-list-ol',
                        'title' => 'Manajemen Antrian',
                        'description' => 'Mengelola nomor dan urutan kendaraan yang masuk.'
                    ],

                    [
                        'icon' => 'fas fa-user-tie',
                        'title' => 'Data Sopir',
                        'description' => 'Mengelola informasi sopir kendaraan.'
                    ],

                    [
                        'icon' => 'fas fa-truck',
                        'title' => 'Data Truk',
                        'description' => 'Mengelola informasi kendaraan operasional.'
                    ],

                    [
                        'icon' => 'fas fa-weight',
                        'title' => 'Penimbangan',
                        'description' => 'Mencatat proses dan hasil penimbangan.'
                    ],

                    [
                        'icon' => 'fas fa-box-open',
                        'title' => 'Bongkar',
                        'description' => 'Mengelola proses bongkar kendaraan.'
                    ],

                    [
                        'icon' => 'fas fa-map-marker-alt',
                        'title' => 'Lokasi',
                        'description' => 'Mengelola lokasi timbang dan bongkar.'
                    ],

                    [
                        'icon' => 'fas fa-chart-bar',
                        'title' => 'Laporan',
                        'description' => 'Menyediakan informasi kegiatan operasional.'
                    ],

                    [
                        'icon' => 'fas fa-users',
                        'title' => 'Pengguna',
                        'description' => 'Mengelola pengguna sistem dan hak akses.'
                    ],

                    [
                        'icon' => 'fas fa-lock',
                        'title' => 'Keamanan',
                        'description' => 'Mendukung pembagian akses berdasarkan peran.'
                    ]

                ];

            @endphp


            @foreach($services as $service)

                <div class="col-md-6 col-lg-4 mb-4">

                    <div class="feature-card">

                        <div class="feature-icon">

                            <i class="{{ $service['icon'] }}"></i>

                        </div>

                        <h5>
                            {{ $service['title'] }}
                        </h5>

                        <p>
                            {{ $service['description'] }}
                        </p>

                    </div>

                </div>

            @endforeach

        </div>

    </div>

</section>

@endsection