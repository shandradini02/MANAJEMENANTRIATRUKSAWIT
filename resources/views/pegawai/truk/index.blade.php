@extends('layouts.apppegawai')

@section('title', 'Data Truk')

@section('content')

<style>
    .truk-page {
        padding: 4px 0;
    }

    .truk-hero {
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

    .truk-hero h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .truk-hero p {
        margin: 0;
        opacity: .88;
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

    .btn-add-truk {
        background: white;
        color: #065f46;
        border: none;
        border-radius: 11px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 6px 15px rgba(0,0,0,.12);
    }

    .btn-add-truk:hover {
        color: #047857;
        transform: translateY(-1px);
    }

    .stat-card {
        border: 0;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(15,23,42,.06);
        transition: transform .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
    }

    .filter-card {
        background: white;
        border: 0;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(15,23,42,.06);
        margin-bottom: 20px;
    }

    .form-control,
    .custom-select {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        min-height: 43px;
    }

    .form-control:focus,
    .custom-select:focus {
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

    .status-active {
        display: inline-block;
        background: #dcfce7;
        color: #15803d;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .status-inactive {
        display: inline-block;
        background: #fee2e2;
        color: #b91c1c;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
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

<div class="truk-page">

    {{-- HERO HEADER --}}
    <div class="truk-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <h3>Data Truk</h3>
                    <p>Kelola data kendaraan truk sawit.</p>
                </div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('pegawai.truk.create') }}" class="btn btn-add-truk">
                    <i class="fas fa-plus mr-1"></i> Tambah Truk
                </a>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm" style="border-radius:12px;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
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

    {{-- STATISTIK KARTU (Custom Green Theme) --}}
    <div class="row mb-4">
        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
            <div class="card stat-card bg-white border-left-success" style="border-left: 5px solid #059669 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted font-weight-bold text-uppercase">Total Truk</small>
                            <h3 class="font-weight-bold mb-0 text-dark mt-1">{{ $truks->total() }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: #d1fae5; color: #047857; font-size: 20px;">
                            <i class="fas fa-truck"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-3 mb-lg-0">
            <div class="card stat-card bg-white" style="border-left: 5px solid #10b981 !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted font-weight-bold text-uppercase">Truk Aktif</small>
                            <h3 class="font-weight-bold mb-0 text-dark mt-1">{{ \App\Models\ModelTruk::where('status', 'aktif')->count() }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: #dcfce7; color: #15803d; font-size: 20px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card stat-card bg-white" style="border-left: 5px solid #64748b !important;">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <small class="text-muted font-weight-bold text-uppercase">Truk Nonaktif</small>
                            <h3 class="font-weight-bold mb-0 text-dark mt-1">{{ \App\Models\ModelTruk::where('status', 'nonaktif')->count() }}</h3>
                        </div>
                        <div class="rounded-circle p-3" style="background: #f1f5f9; color: #64748b; font-size: 20px;">
                            <i class="fas fa-ban"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER CARD --}}
    <div class="filter-card card">
        <div class="card-body">
            <form method="GET" action="{{ route('pegawai.truk.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted">Pencarian</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white border-right-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                            </div>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   class="form-control border-left-0"
                                   placeholder="Cari nomor polisi, jenis, atau merk...">
                        </div>
                    </div>

                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted">Status</label>
                        <select name="status" class="custom-select">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-filter flex-fill mr-2">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <a href="{{ route('pegawai.truk.index') }}" class="btn btn-reset" style="min-height: 43px; border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; font-weight: 600; display: flex; align-items: center; justify-content: center; padding: 0 15px;">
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
                    <h5 class="mb-1 font-weight-bold">Daftar Truk</h5>
                    <small class="text-muted">Total {{ $truks->total() }} data truk</small>
                </div>
                <div>
                    <span class="badge badge-light px-3 py-2">
                        <i class="fas fa-truck mr-1 text-success"></i> {{ $truks->total() }} Truk
                    </span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width:60px;">#</th>
                        <th>Nomor Polisi</th>
                        <th>Jenis Truk</th>
                        <th>Merk</th>
                        <th>Kapasitas</th>
                        <th>Tahun</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width:145px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($truks as $index => $truk)
                        <tr>
                            <td class="text-center">
                                {{ $truks->firstItem() + $index }}
                            </td>
                            <td>
                                <div class="font-weight-bold">
                                    {{ $truk->nomor_polisi }}
                                </div>
                            </td>
                            <td>
                                {{ $truk->jenis_truk }}
                            </td>
                            <td>
                                {{ $truk->merk ?: '-' }}
                            </td>
                            <td>
                                {{ number_format($truk->kapasitas, 2, ',', '.') }} Ton
                            </td>
                            <td>
                                {{ $truk->tahun ?: '-' }}
                            </td>
                            <td class="text-center">
                                @if($truk->status === 'aktif')
                                    <span class="status-active">
                                        <i class="fas fa-check-circle mr-1"></i> Aktif
                                    </span>
                                @else
                                    <span class="status-inactive">
                                        <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('pegawai.truk.show', $truk) }}"
                                   class="action-btn action-view"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('pegawai.truk.edit', $truk) }}"
                                   class="action-btn action-edit"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('pegawai.truk.destroy', $truk) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data truk {{ $truk->nomor_polisi }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="action-btn action-delete"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <h5 class="font-weight-bold">Data truk belum tersedia</h5>
                                    <p class="text-muted">Belum ada data yang sesuai dengan pencarian.</p>
                                    <a href="{{ route('pegawai.truk.create') }}"
                                       class="btn btn-success"
                                       style="border-radius:10px;">
                                        <i class="fas fa-plus mr-1"></i> Tambah Truk
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($truks->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan
                        {{ $truks->firstItem() ?? 0 }}
                        -
                        {{ $truks->lastItem() ?? 0 }}
                        dari
                        {{ $truks->total() }}
                        data
                    </small>
                    {{ $truks->links() }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection