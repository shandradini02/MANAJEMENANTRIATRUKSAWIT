@extends('layouts.apppegawai')

@section('title', 'Laporan')

@section('content')

<style>

    .report-header {
        background: linear-gradient(
            135deg,
            #065f46,
            #059669,
            #10b981
        );

        border-radius: 18px;
        padding: 28px;
        color: white;
        margin-bottom: 22px;
        box-shadow: 0 12px 30px rgba(5, 150, 105, .2);
    }

    .report-header h3 {
        font-weight: 800;
        margin-bottom: 5px;
    }

    .report-header p {
        margin: 0;
        color: rgba(255,255,255,.85);
    }

    .report-stat {
        background: white;
        border-radius: 15px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        height: 100%;
        transition: .2s;
    }

    .report-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,.06);
    }

    .report-stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 13px;
    }

    .green-primary {
        background: #ecfdf5;
        color: #059669;
    }

    .green-teal {
        background: #f0fdfa;
        color: #0d9488;
    }

    .green-lime {
        background: #f7fee7;
        color: #65a30d;
    }

    .orange {
        background: #fff7ed;
        color: #ea580c;
    }

    .emerald {
        background: #d1fae5;
        color: #047857;
    }

    .report-stat-label {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 3px;
    }

    .report-stat-value {
        font-size: 25px;
        font-weight: 800;
        color: #111827;
    }

    .filter-card {
        border: 1px solid #e5e7eb;
        border-top: 4px solid #059669;
        border-radius: 15px;
        background: white;
    }

    .table-card {
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        overflow: hidden;
        background: white;
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 20px;
    }

    .report-table th {
        background: #e8f5e9;
        color: #065f46;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .3px;
        white-space: nowrap;
    }

    .report-table td {
        font-size: 13px;
        vertical-align: middle;
    }

    .status-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-menunggu {
        background: #fff7ed;
        color: #c2410c;
    }

    .status-dipanggil {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .status-ditimbang {
        background: #f5f3ff;
        color: #6d28d9;
    }

    .status-bongkar {
        background: #fdf2f8;
        color: #be185d;
    }

    .status-selesai {
        background: #ecfdf5;
        color: #047857;
    }

</style>


<div class="container-fluid">


    {{-- HEADER --}}
    <div class="report-header">

        <div class="d-flex justify-content-between align-items-center">

            <div>

                <h3>
                    <i class="fas fa-chart-bar mr-2"></i>
                    Laporan Operasional
                </h3>

                <p>
                    Rekapitulasi aktivitas antrian truk sawit.
                </p>

            </div>


            <div>

                <a href="{{ route('pegawai.laporan.cetak', request()->query()) }}"
                   target="_blank"
                   class="btn btn-light text-success font-weight-bold shadow-sm">

                    <i class="fas fa-print mr-1"></i>
                    Cetak Laporan

                </a>

            </div>

        </div>

    </div>


    {{-- FILTER --}}
    <div class="card filter-card mb-4 shadow-sm">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('pegawai.laporan.index') }}">

                <div class="row align-items-end">

                    <div class="col-md-4 mb-3 mb-md-0">

                        <label class="font-weight-bold text-dark small">
                            Tanggal Mulai
                        </label>

                        <input type="date"
                               name="tanggal_mulai"
                               class="form-control bg-light border-0"
                               value="{{ $tanggalMulai }}">

                    </div>


                    <div class="col-md-4 mb-3 mb-md-0">

                        <label class="font-weight-bold text-dark small">
                            Tanggal Selesai
                        </label>

                        <input type="date"
                               name="tanggal_selesai"
                               class="form-control bg-light border-0"
                               value="{{ $tanggalSelesai }}">

                    </div>


                    <div class="col-md-4">

                        <button type="submit"
                                class="btn btn-success shadow-sm">

                            <i class="fas fa-filter mr-1"></i>
                            Tampilkan

                        </button>


                        <a href="{{ route('pegawai.laporan.index') }}"
                           class="btn btn-outline-success">

                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- STATISTIK --}}
    <div class="row mb-4">


        <div class="col-lg col-md-4 col-6 mb-3">

            <div class="report-stat">

                <div class="report-stat-icon green-primary">
                    <i class="fas fa-truck"></i>
                </div>

                <div class="report-stat-label">
                    Total Antrian
                </div>

                <div class="report-stat-value">
                    {{ $statistik['total'] }}
                </div>

            </div>

        </div>


        <div class="col-lg col-md-4 col-6 mb-3">

            <div class="report-stat">

                <div class="report-stat-icon orange">
                    <i class="fas fa-clock"></i>
                </div>

                <div class="report-stat-label">
                    Menunggu
                </div>

                <div class="report-stat-value">
                    {{ $statistik['menunggu'] }}
                </div>

            </div>

        </div>


        <div class="col-lg col-md-4 col-6 mb-3">

            <div class="report-stat">

                <div class="report-stat-icon green-teal">
                    <i class="fas fa-weight-hanging"></i>
                </div>

                <div class="report-stat-label">
                    Ditimbang
                </div>

                <div class="report-stat-value">
                    {{ $statistik['ditimbang'] }}
                </div>

            </div>

        </div>


        <div class="col-lg col-md-4 col-6 mb-3">

            <div class="report-stat">

                <div class="report-stat-icon green-lime">
                    <i class="fas fa-truck-loading"></i>
                </div>

                <div class="report-stat-label">
                    Bongkar
                </div>

                <div class="report-stat-value">
                    {{ $statistik['bongkar'] }}
                </div>

            </div>

        </div>


        <div class="col-lg col-md-4 col-6 mb-3">

            <div class="report-stat">

                <div class="report-stat-icon emerald">
                    <i class="fas fa-check-circle"></i>
                </div>

                <div class="report-stat-label">
                    Selesai
                </div>

                <div class="report-stat-value">
                    {{ $statistik['selesai'] }}
                </div>

            </div>

        </div>

    </div>


    {{-- BERAT BERSIH --}}
    <div class="card mb-4 shadow-sm"
         style="
            border:0;
            border-radius:15px;
            background:linear-gradient(135deg, #ecfdf5, #d1fae5);
         ">

        <div class="card-body py-3">

            <div class="d-flex align-items-center">

                <div
                    style="
                        width:50px;
                        height:50px;
                        border-radius:13px;
                        background:white;
                        color:#059669;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin-right:15px;
                        box-shadow: 0 4px 10px rgba(5,150,105,0.15);
                    "
                >

                    <i class="fas fa-weight-hanging fa-lg"></i>

                </div>

                <div>

                    <div class="text-muted small font-weight-bold">
                        TOTAL BERAT BERSIH
                    </div>

                    <div class="font-weight-bold"
                         style="font-size:25px;color:#065f46;">

                        {{ number_format($statistik['berat_bersih'], 0, ',', '.') }}
                        <span style="font-size:18px;">Kg</span>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- TABEL --}}
    <div class="table-card shadow-sm">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <strong>
                        <i class="fas fa-list mr-2 text-success"></i>
                        Detail Laporan
                    </strong>

                    <div class="text-muted small mt-1">

                        Periode:
                        {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
                        -
                        {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}

                    </div>

                </div>

                <span class="badge badge-success px-3 py-2">

                    {{ $data->count() }} Data

                </span>

            </div>

        </div>


        <div class="table-responsive">

            <table class="table table-hover report-table mb-0">

                <thead>

                    <tr>

                        <th>No</th>

                        <th>Tanggal</th>

                        <th>Antrian</th>

                        <th>Sopir</th>

                        <th>Truk</th>

                        <th>Lokasi</th>

                        <th>Jam Masuk</th>

                        <th>Berat Bersih</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($data as $item)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                            </td>

                            <td>

                                <strong class="text-success">
                                    {{ $item->nomor_antrian }}
                                </strong>

                            </td>

                            <td>

                                {{ optional($item->sopir)->nama ?? '-' }}

                            </td>

                            <td>

                                {{ optional($item->truk)->nomor_polisi ?? '-' }}

                            </td>

                            <td>

                                {{ optional($item->lokasi)->nama_lokasi ?? '-' }}

                            </td>

                            <td>

                                {{ $item->jam_masuk
                                    ? \Carbon\Carbon::parse($item->jam_masuk)->format('H:i')
                                    : '-' }}

                            </td>

                            <td>

                                @if(optional($item->timbangan)->berat_bersih)

                                    <strong>
                                        {{ number_format(
                                            $item->timbangan->berat_bersih,
                                            0,
                                            ',',
                                            '.'
                                        ) }}
                                        Kg
                                    </strong>

                                @else

                                    -

                                @endif

                            </td>

                            <td>

                                @php
                                    $statusClass = match($item->status) {
                                        'menunggu' => 'status-menunggu',
                                        'dipanggil' => 'status-dipanggil',
                                        'ditimbang' => 'status-ditimbang',
                                        'bongkar' => 'status-bongkar',
                                        'selesai' => 'status-selesai',
                                        default => 'status-menunggu',
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">

                                    {{ ucfirst($item->status) }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9"
                                class="text-center py-5">

                                <i class="fas fa-file-alt fa-3x text-success opacity-50 mb-3"></i>

                                <h5 class="text-muted">
                                    Tidak ada data laporan
                                </h5>

                                <p class="text-muted mb-0 small">
                                    Tidak ditemukan data pada periode yang dipilih.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection