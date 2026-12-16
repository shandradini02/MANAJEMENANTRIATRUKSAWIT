@extends('layouts.apppegawai')

@section('title', 'Dashboard Pegawai')

@section('content')

<div class="content">
    <div class="container-fluid">

        {{-- HEADER --}}
        <div class="row align-items-center mb-4">
            <div class="col-md-8">
                <h1 class="m-0" style="color: #064e3b; font-weight: 700;">
                    Dashboard Pegawai
                </h1>
                <p class="text-muted mt-2 mb-0">
                    Selamat datang kembali,
                    <strong style="color: #047857;">
                        {{ Auth::user()->name ?? 'Pegawai' }}
                    </strong>.
                    Kelola aktivitas antrian truk sawit melalui halaman ini.
                </p>
            </div>

            <div class="col-md-4 text-md-right mt-3 mt-md-0">
                <div
                    class="d-inline-flex align-items-center px-3 py-2"
                    style="
                        background:#ffffff;
                        border-radius:12px;
                        border: 1px solid #d1fae5;
                        box-shadow:0 5px 20px rgba(6,78,59,.06);
                    "
                >
                    <i class="far fa-calendar-alt mr-2" style="color: #10b981;"></i>
                    <span class="text-muted">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        {{-- STATISTIK UTAMA --}}
        <div class="row">

            {{-- TOTAL ANTRIAN --}}
            <div class="col-lg-3 col-md-6">
                <div
                    class="dashboard-card p-4 mb-4"
                    style="
                        background:linear-gradient(135deg, #064e3b, #065f46);
                        color:white;
                        border-radius: 13px;
                        box-shadow: 0 8px 20px rgba(6, 78, 59, 0.15);
                    "
                >
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1" style="opacity:.85; font-size: 13px;">
                                Total Antrian
                            </p>
                            <h2 class="font-weight-bold mb-0">
                                {{ $totalAntrian }}
                            </h2>
                        </div>
                        <div>
                            <i class="fas fa-list-ol fa-2x" style="opacity:.65;"></i>
                        </div>
                    </div>
                    <div class="mt-3" style="opacity:.80; font-size: 12px;">
                        Antrian hari ini
                    </div>
                </div>
            </div>

            {{-- SOPIR --}}
            <div class="col-lg-3 col-md-6">
                <div
                    class="dashboard-card p-4 mb-4"
                    style="
                        background:linear-gradient(135deg, #065f46, #047857);
                        color:white;
                        border-radius: 13px;
                        box-shadow: 0 8px 20px rgba(4, 120, 87, 0.15);
                    "
                >
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1" style="opacity:.85; font-size: 13px;">
                                Data Sopir
                            </p>
                            <h2 class="font-weight-bold mb-0">
                                {{ $totalSopir }}
                            </h2>
                        </div>
                        <i class="fas fa-user-tie fa-2x" style="opacity:.65;"></i>
                    </div>
                    <div class="mt-3" style="opacity:.80; font-size: 12px;">
                        Data sopir terdaftar
                    </div>
                </div>
            </div>

            {{-- TRUK --}}
            <div class="col-lg-3 col-md-6">
                <div
                    class="dashboard-card p-4 mb-4"
                    style="
                        background:linear-gradient(135deg, #047857, #10b981);
                        color:white;
                        border-radius: 13px;
                        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.15);
                    "
                >
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1" style="opacity:.85; font-size: 13px;">
                                Data Truk
                            </p>
                            <h2 class="font-weight-bold mb-0">
                                {{ $totalTruk }}
                            </h2>
                        </div>
                        <i class="fas fa-truck fa-2x" style="opacity:.65;"></i>
                    </div>
                    <div class="mt-3" style="opacity:.80; font-size: 12px;">
                        Truk terdaftar
                    </div>
                </div>
            </div>

            {{-- TIMBANGAN (DIUBAH JADI HIJAU) --}}
            <div class="col-lg-3 col-md-6">
                <div
                    class="dashboard-card p-4 mb-4"
                    style="
                        background:linear-gradient(135deg, #059669, #047857);
                        color:white;
                        border-radius: 13px;
                        box-shadow: 0 8px 20px rgba(5, 150, 105, 0.15);
                    "
                >
                    <div class="d-flex justify-content-between">
                        <div>
                            <p class="mb-1" style="opacity:.85; font-size: 13px;">
                                Timbangan
                            </p>
                            <h2 class="font-weight-bold mb-0">
                                {{ $totalTimbangan }}
                            </h2>
                        </div>
                        <i class="fas fa-weight-hanging fa-2x" style="opacity:.65;"></i>
                    </div>
                    <div class="mt-3" style="opacity:.80; font-size: 12px;">
                        Aktivitas timbangan
                    </div>
                </div>
            </div>

        </div>

        {{-- STATUS ANTRIAN --}}
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm dashboard-card" style="border-radius: 13px;">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="font-weight-bold mb-1" style="color: #064e3b;">
                                    Status Antrian
                                </h5>
                                <p class="text-muted mb-0">
                                    Ringkasan antrian truk saat ini
                                </p>
                            </div>
                            <i class="fas fa-chart-pie" style="color: #10b981; font-size: 20px;"></i>
                        </div>
                    </div>

                    <div class="card-body px-4 pb-4">
                        <div class="row">
                            @foreach($statusAntrian as $status)
                                <div class="col-md-4 col-sm-6 mb-3">
                                    <div
                                        class="p-3"
                                        style="
                                            background:#f0fdf4;
                                            border-radius:12px;
                                            border:1px solid #a7f3d0;
                                        "
                                    >
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="mr-3"
                                                style="
                                                    width:42px;
                                                    height:42px;
                                                    border-radius:10px;
                                                    background:#d1fae5;
                                                    display:flex;
                                                    align-items:center;
                                                    justify-content:center;
                                                    color:#065f46;
                                                "
                                            >
                                                <i class="{{ $status['icon'] }}"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">
                                                    {{ $status['nama'] }}
                                                </div>
                                                <strong style="font-size:20px; color: #064e3b;">
                                                    {{ $status['jumlah'] }}
                                                </strong>
                                                <span class="text-muted small">
                                                    truk
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- AKSI CEPAT --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm dashboard-card" style="border-radius: 13px;">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="font-weight-bold mb-1" style="color: #064e3b;">
                            Aksi Cepat
                        </h5>
                        <p class="text-muted mb-0">
                            Menu operasional pegawai
                        </p>
                    </div>

                    <div class="card-body px-4">
                        <a
                            href="{{ Route::has('pegawai.antrian.index') ? route('pegawai.antrian.index') : '#' }}"
                            class="btn btn-block text-left mb-2"
                            style="
                                background:#f0fdf4;
                                color:#065f46;
                                border-radius:10px;
                                padding:12px 15px;
                                border: 1px solid #a7f3d0;
                                font-weight: 600;
                                transition: all .2s;
                            "
                        >
                            <i class="fas fa-list-ol mr-2" style="color: #10b981;"></i>
                            Kelola Antrian
                            <i class="fas fa-chevron-right float-right mt-1" style="font-size: 12px; color: #10b981;"></i>
                        </a>

                        <a
                            href="{{ Route::has('pegawai.timbangan.index') ? route('pegawai.timbangan.index') : '#' }}"
                            class="btn btn-block text-left mb-2"
                            style="
                                background:#f0fdf4;
                                color:#065f46;
                                border-radius:10px;
                                padding:12px 15px;
                                border: 1px solid #074627;
                                font-weight: 600;
                                transition: all .2s;
                            "
                        >
                            <i class="fas fa-weight-hanging mr-2" style="color: #05412d;"></i>
                            Data Timbangan
                            <i class="fas fa-chevron-right float-right mt-1" style="font-size: 12px; color: #10b981;"></i>
                        </a>

                        <a
                            href="{{ Route::has('pegawai.bongkar.index') ? route('pegawai.bongkar.index') : '#' }}"
                            class="btn btn-block text-left mb-2"
                            style="
                                background:#f0fdf4;
                                color:#065f46;
                                border-radius:10px;
                                padding:12px 15px;
                                border: 1px solid #a7f3d0;
                                font-weight: 600;
                                transition: all .2s;
                            "
                        >
                            <i class="fas fa-truck-loading mr-2" style="color: #10b981;"></i>
                            Proses Bongkar
                            <i class="fas fa-chevron-right float-right mt-1" style="font-size: 12px; color: #10b981;"></i>
                        </a>

                        <a
                            href="{{ Route::has('pegawai.laporan.index') ? route('pegawai.laporan.index') : '#' }}"
                            class="btn btn-block text-left"
                            style="
                                background:#f0fdf4;
                                color:#065f46;
                                border-radius:10px;
                                padding:12px 15px;
                                border: 1px solid #a7f3d0;
                                font-weight: 600;
                                transition: all .2s;
                            "
                        >
                            <i class="fas fa-chart-bar mr-2" style="color: #10b981;"></i>
                            Lihat Laporan
                            <i class="fas fa-chevron-right float-right mt-1" style="font-size: 12px; color: #10b981;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- ANTRIAN TERBARU --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm dashboard-card" style="border-radius: 13px;">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="font-weight-bold mb-1" style="color: #064e3b;">
                                    Antrian Terbaru
                                </h5>
                                <p class="text-muted mb-0">
                                    Contoh data tampilan dashboard
                                </p>
                            </div>
                            <span
                                class="badge"
                                style="
                                    background:#d1fae5;
                                    color:#065f46;
                                    padding:8px 12px;
                                    border-radius:8px;
                                    font-weight: 700;
                                "
                            >
                                DATA DUMMY
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr style="color: #064e3b;">
                                        <th class="px-4">No. Antrian</th>
                                        <th>No. Polisi</th>
                                        <th>Sopir</th>
                                        <th>Lokasi</th>
                                        <th>Jam</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($antrianTerbaru as $antrian)
                                        <tr>
                                            <td class="px-4">
                                                <strong style="color: #064e3b;">
                                                    {{ $antrian->nomor_antrian }}
                                                </strong>
                                            </td>
                                            <td>{{ $antrian->nomor_polisi }}</td>
                                            <td>{{ $antrian->nama_sopir }}</td>
                                            <td>{{ $antrian->lokasi }}</td>
                                            <td>
                                                <i class="far fa-clock text-muted mr-1"></i>
                                                {{ $antrian->jam }}
                                            </td>
                                            <td>
                                                @php
                                                    $badge = match($antrian->status) {
                                                        'Menunggu' => 'badge-warning',
                                                        'Dipanggil' => 'badge-success',
                                                        'Ditimbang' => 'badge-info',
                                                        'Bongkar' => 'badge-secondary',
                                                        'Selesai' => 'badge-dark',
                                                        default => 'badge-light',
                                                    };
                                                @endphp
                                                <span class="badge {{ $badge }} px-2 py-1">
                                                    {{ $antrian->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="row mt-4 pb-4">
            <div class="col-12">
                <div
                    class="p-4"
                    style="
                        background:linear-gradient(135deg, #064e3b, #047857);
                        border-radius:16px;
                        color:#ffffff;
                        box-shadow:0 10px 30px rgba(6, 88, 67, 0.15);
                    "
                >
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <h5 class="font-weight-bold">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informasi Sistem
                            </h5>
                            <p class="mb-0" style="color:#d1fae5;">
                                Dashboard pegawai saat ini menggunakan data dummy untuk keperluan tampilan. 
                                Data database akan dihubungkan pada tahap berikutnya setelah seluruh tampilan selesai.
                            </p>
                        </div>
                        <div class="col-md-3 text-md-right mt-3 mt-md-0">
                            <span
                                class="badge"
                                style="
                                    background:rgba(255,255,255,.15);
                                    color:#ffffff;
                                    padding:10px 14px;
                                    border-radius:8px;
                                "
                            >
                                <i class="fas fa-code mr-1"></i>
                                Mode Tampilan
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection