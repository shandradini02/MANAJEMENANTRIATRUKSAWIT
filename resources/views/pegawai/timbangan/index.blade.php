@extends('layouts.apppegawai')

@section('title', 'Data Timbangan')

@section('content')

<style>
    .timbangan-page {
        padding: 4px 0;
    }

    .timbangan-hero {
        background: linear-gradient(
            135deg,
            #059669 0%,
            #047857 55%,
            #065f46 100%
        );
        border-radius: 20px;
        padding: 25px;
        color: white;
        margin-bottom: 22px;
        box-shadow: 0 12px 30px rgba(5, 150, 105, .18);
    }

    .timbangan-hero h4 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .timbangan-hero small {
        opacity: .88;
        font-size: 14px;
    }

    .hero-icon {
        width: 62px;
        height: 62px;
        border-radius: 17px;
        background: rgba(255,255,255,.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 27px;
        backdrop-filter: blur(5px);
    }

    .btn-add-timbangan {
        background: white;
        color: #065f46;
        border: none;
        border-radius: 11px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 6px 15px rgba(0,0,0,.12);
    }

    .btn-add-timbangan:hover {
        color: #047857;
        transform: translateY(-1px);
    }

    .filter-card {
        background: white;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(15,23,42,.06);
        margin-bottom: 20px;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        min-height: 43px;
    }

    .form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16,185,129,.10);
    }

    .btn-filter {
        min-height: 43px;
        border-radius: 10px;
        background: #059669;
        border: none;
        color: white;
        font-weight: 600;
    }

    .btn-filter:hover {
        background: #047857;
        color: white;
    }

    .btn-reset {
        min-height: 43px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 18px;
    }

    .table-card {
        background: white;
        border: 0;
        border-radius: 17px;
        overflow: hidden;
        box-shadow: 0 5px 22px rgba(15,23,42,.06);
    }

    .table-card .card-header {
        background: white;
        border-bottom: 1px solid #eef2f7;
        padding: 19px 22px;
    }

    .table thead th {
        background: #f8fafc;
        border: 0;
        color: #64748b;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        padding: 15px;
    }

    .table tbody td {
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        padding: 14px 15px;
        color: #334155;
    }

    .action-btn {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 4px;
    }

    .action-view {
        background: #d1fae5;
        color: #047857;
    }

    .action-edit {
        background: #e0f2fe;
        color: #0284c7;
    }

    .action-delete {
        background: #ffe4e6;
        color: #e11d48;
    }

    .empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 70px;
        height: 70px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin: 0 auto 15px;
    }

    .page-link {
        border-radius: 8px !important;
        margin: 0 2px;
        border: 0;
        color: #059669;
    }

    .page-item.active .page-link {
        background: #059669;
        border-color: #059669;
    }
</style>

<div class="timbangan-page container-fluid py-3">

    {{-- HERO HEADER --}}
    <div class="timbangan-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-weight-hanging"></i>
                </div>
                <div>
                    <h4>Data Timbangan</h4>
                    <small>Kelola data penimbangan truk sawit.</small>
                </div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('pegawai.timbangan.create') }}" class="btn btn-add-timbangan">
                    <i class="fas fa-plus mr-1"></i> Tambah Timbangan
                </a>
            </div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm" style="border-radius:12px;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm" style="border-radius:12px;">
            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i> Terjadi kesalahan.
            </strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER --}}
    <div class="filter-card card">
        <div class="card-body">
            <form method="GET" action="{{ route('pegawai.timbangan.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-5 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted">Nomor Antrian</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nomor antrian..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted">Tanggal</label>
                        <input type="date"
                               name="tanggal"
                               class="form-control"
                               value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-filter flex-fill mr-2">
                                <i class="fas fa-search mr-1"></i> Cari
                            </button>
                            <a href="{{ route('pegawai.timbangan.index') }}" class="btn btn-reset" title="Reset">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="table-card card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 font-weight-bold">Daftar Timbangan</h5>
                    <small class="text-muted">Total {{ $timbangans->total() }} data penimbangan</small>
                </div>
                <div>
                    <span class="badge badge-light px-3 py-2">
                        <i class="fas fa-weight-hanging mr-1 text-success"></i> {{ $timbangans->total() }} Data
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Antrian</th>
                            <th>Sopir</th>
                            <th>Truk</th>
                            <th>Berat Masuk</th>
                            <th>Berat Keluar</th>
                            <th>Berat Bersih</th>
                            <th>Tanggal</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($timbangans as $timbangan)
                            <tr>
                                <td>{{ $timbangans->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="badge badge-light border px-2 py-1 font-weight-bold text-success">
                                        {{ $timbangan->antrian->nomor_antrian ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ $timbangan->antrian->sopir->nama ?? '-' }}</td>
                                <td>
                                    <span class="font-weight-bold">{{ $timbangan->antrian->truk->nomor_polisi ?? '-' }}</span>
                                </td>
                                <td>{{ number_format($timbangan->berat_masuk, 2, ',', '.') }} kg</td>
                                <td>
                                    @if($timbangan->berat_keluar !== null)
                                        {{ number_format($timbangan->berat_keluar, 2, ',', '.') }} kg
                                    @else
                                        <span class="text-muted">Belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    @if($timbangan->berat_bersih !== null)
                                        <strong class="text-success">
                                            {{ number_format($timbangan->berat_bersih, 2, ',', '.') }} kg
                                        </strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $timbangan->tanggal_timbang?->format('d/m/Y') }}
                                    <br>
                                    <small class="text-muted">{{ $timbangan->jam_timbang ?? '-' }}</small>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('pegawai.timbangan.show', $timbangan) }}"
                                       class="action-btn action-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pegawai.timbangan.edit', $timbangan) }}"
                                       class="action-btn action-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('pegawai.timbangan.destroy', $timbangan) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data timbangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-weight-hanging"></i>
                                        </div>
                                        <h5 class="font-weight-bold">Belum ada data timbangan</h5>
                                        <p class="text-muted">Silakan tambahkan data penimbangan truk.</p>
                                        <a href="{{ route('pegawai.timbangan.create') }}"
                                           class="btn btn-success"
                                           style="border-radius:10px;">
                                            <i class="fas fa-plus mr-1"></i> Tambah Timbangan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- PAGINATION --}}
        @if($timbangans->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan
                        {{ $timbangans->firstItem() ?? 0 }}
                        -
                        {{ $timbangans->lastItem() ?? 0 }}
                        dari
                        {{ $timbangans->total() }}
                        data
                    </small>
                    {{ $timbangans->links() }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection