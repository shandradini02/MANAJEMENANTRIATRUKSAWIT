
@extends('layouts.appadmin')

@section('title', 'Data Sopir')

@section('content')

<style>
    /* =========================================
       TEMA GREEN NEON - GIRLY MODERN
    ========================================= */

    .sopir-page {
        --green-dark: #047857;
        --green-main: #059669;
        --green-neon: #a3e635;
        --green-light: #d1fae5;
        --mint: #ecfdf5;
        --pink: #f9a8d4;
        --text-dark: #183b32;
        color: var(--text-dark);
        padding-bottom: 25px;
    }

    .sopir-page .hero-sopir {
        position: relative;
        overflow: hidden;
        border-radius: 20px;
        padding: 25px 28px;
        margin-bottom: 22px;
        color: white;
        background: linear-gradient(115deg, #047857, #059669 55%, #10b981);
        box-shadow: 0 10px 28px rgba(5, 150, 105, .20);
    }

    .sopir-page .hero-sopir::before {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        right: 9%;
        top: -135px;
        border-radius: 50%;
        background: rgba(163, 230, 53, .20);
    }

    .sopir-page .hero-sopir::after {
        content: "";
        position: absolute;
        width: 130px;
        height: 130px;
        right: -25px;
        bottom: -75px;
        border-radius: 50%;
        background: rgba(249, 168, 212, .23);
    }

    .sopir-page .hero-icon {
        width: 58px;
        height: 58px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 18px;
        color: #fff;
        font-size: 25px;
        background: rgba(255,255,255,.18);
        border: 1px solid rgba(255,255,255,.22);
        box-shadow: inset 0 0 15px rgba(255,255,255,.10);
    }

    .sopir-page .hero-sopir h3 {
        font-weight: 800;
        margin: 0 0 5px;
        letter-spacing: -.5px;
    }

    .sopir-page .hero-sopir p {
        margin: 0;
        color: #d1fae5;
        font-size: 13px;
    }

    .sopir-page .btn-add-sopir {
        position: relative;
        z-index: 2;
        color: #047857;
        background: #fff;
        border: 0;
        border-radius: 12px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 5px 15px rgba(0,0,0,.10);
        transition: .25s ease;
    }

    .sopir-page .btn-add-sopir:hover {
        color: #064e3b;
        background: #d9f99d;
        transform: translateY(-3px);
        box-shadow: 0 8px 18px rgba(163,230,53,.25);
    }

    .sopir-page .stat-card {
        position: relative;
        overflow: hidden;
        background: #fff;
        border: 1px solid #e5f5ec;
        border-radius: 17px;
        padding: 18px;
        height: 100%;
        box-shadow: 0 5px 18px rgba(16, 90, 62, .055);
        transition: .25s ease;
    }

    .sopir-page .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 23px rgba(16, 90, 62, .11);
    }

    .sopir-page .stat-icon {
        width: 44px;
        height: 44px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 14px;
        font-size: 19px;
    }

    .sopir-page .stat-total .stat-icon {
        color: #047857;
        background: #d1fae5;
    }

    .sopir-page .stat-active .stat-icon {
        color: #65a30d;
        background: #ecfccb;
    }

    .sopir-page .stat-inactive .stat-icon {
        color: #db2777;
        background: #fce7f3;
    }

    .sopir-page .stat-number {
        font-size: 25px;
        font-weight: 800;
        color: #14532d;
        line-height: 1.2;
    }

    .sopir-page .stat-label {
        color: #82968c;
        font-size: 12px;
        margin-top: 5px;
    }

    .sopir-page .main-card {
        background: #fff;
        border: 1px solid #e4f4eb;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 6px 22px rgba(16, 90, 62, .06);
    }

    .sopir-page .card-heading {
        padding: 20px 22px;
        border-bottom: 1px solid #edf5ef;
        background: linear-gradient(100deg, #fff, #f0fdf4);
    }

    .sopir-page .card-heading h5 {
        color: #14532d;
        font-size: 16px;
        font-weight: 800;
        margin: 0 0 4px;
    }

    .sopir-page .card-heading small {
        color: #8ba197;
        font-size: 12px;
    }

    .sopir-page .filter-area {
        padding: 19px 22px;
        background: #fbfefc;
        border-bottom: 1px solid #edf5ef;
    }

    .sopir-page .form-control {
        height: 42px;
        border: 1px solid #dceee3;
        border-radius: 10px;
        font-size: 13px;
        color: #285444;
        box-shadow: none;
    }

    .sopir-page .form-control:focus {
        border-color: #34d399;
        box-shadow: 0 0 0 3px rgba(52, 211, 153, .13);
    }

    .sopir-page label {
        color: #426657;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .sopir-page .btn-search {
        color: white;
        background: linear-gradient(135deg, #059669, #10b981);
        border: 0;
        border-radius: 10px;
        height: 42px;
        padding: 0 17px;
        font-weight: 700;
        font-size: 13px;
        transition: .2s;
    }

    .sopir-page .btn-search:hover {
        background: #047857;
        transform: translateY(-2px);
    }

    .sopir-page .btn-reset {
        color: #647b70;
        background: #edf7f0;
        border: 0;
        border-radius: 10px;
        height: 42px;
        padding: 0 15px;
        font-size: 13px;
        font-weight: 600;
    }

    .sopir-page .table {
        margin: 0;
        color: #36594b;
        font-size: 13px;
    }

    .sopir-page .table thead th {
        padding: 15px 17px;
        color: #648273;
        background: #f5fbf7;
        border-top: 0;
        border-bottom: 1px solid #e8f2eb;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .sopir-page .table tbody td {
        padding: 15px 17px;
        vertical-align: middle;
        border-top: 1px solid #f0f5f1;
    }

    .sopir-page .table tbody tr {
        transition: .2s ease;
    }

    .sopir-page .table tbody tr:hover {
        background: #f4fff7;
    }

    .sopir-page .number-cell {
        color: #9aafa3;
        font-weight: 700;
    }

    .sopir-page .sopir-name {
        color: #14532d;
        font-weight: 800;
    }

    .sopir-page .nik-text {
        color: #678475;
        font-size: 12px;
    }

    .sopir-page .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 30px;
        font-size: 10px;
        font-weight: 800;
    }

    .sopir-page .status-active {
        color: #047857;
        background: #d1fae5;
    }

    .sopir-page .status-inactive {
        color: #be185d;
        background: #fce7f3;
    }

    .sopir-page .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .sopir-page .action-btn {
        width: 33px;
        height: 33px;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        border: 0;
        border-radius: 10px;
        margin-right: 3px;
        transition: .2s;
    }

    .sopir-page .action-btn:hover {
        transform: translateY(-3px);
    }

    .sopir-page .btn-detail {
        color: #047857;
        background: #d1fae5;
    }

    .sopir-page .btn-edit {
        color: #a16207;
        background: #fef3c7;
    }

    .sopir-page .btn-delete {
        color: #be185d;
        background: #fce7f3;
    }

    .sopir-page .empty-state {
        padding: 55px 20px !important;
        text-align: center;
    }

    .sopir-page .empty-icon {
        width: 72px;
        height: 72px;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 15px;
        border-radius: 23px;
        color: #059669;
        background: #d1fae5;
        font-size: 30px;
    }

    .sopir-page .pagination {
        margin-bottom: 0;
    }

    .sopir-page .page-link {
        color: #059669;
        border-color: #e5f2e9;
        border-radius: 8px;
        margin: 0 3px;
    }

    .sopir-page .page-item.active .page-link {
        background: #059669;
        border-color: #059669;
        color: #fff;
    }

    .sopir-page .alert {
        border: 0;
        border-radius: 12px;
        font-size: 13px;
    }

    @media (max-width: 767px) {
        .sopir-page .hero-sopir {
            padding: 20px;
        }

        .sopir-page .hero-sopir .hero-content {
            margin-bottom: 15px;
        }

        .sopir-page .btn-add-sopir {
            width: 100%;
        }

        .sopir-page .filter-area {
            padding: 16px;
        }

        .sopir-page .card-heading {
            padding: 17px;
        }
    }
</style>

<div class="container-fluid sopir-page">

    {{-- HEADER --}}
    <div class="hero-sopir">
        <div class="row align-items-center position-relative">
            <div class="col-md-8 hero-content">
                <div class="d-flex align-items-center">
                    <div class="hero-icon mr-3">
                        <i class="fas fa-user-tie"></i>
                    </div>

                    <div>
                        <h3>Data Sopir</h3>
                        <p>Kelola data sopir truk sawit dengan mudah dan teratur.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 text-md-right">
                <a href="{{ route('admin.sopir.create') }}"
                   class="btn btn-add-sopir">
                    <i class="fas fa-plus mr-1"></i>
                    Tambah Sopir
                    <i class="fas fa-sparkles ml-1"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row mb-3">
        <div class="col-md-4 mb-3">
            <div class="stat-card stat-total">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">{{ $sopirs->total() }}</div>
                        <div class="stat-label">Total Data Sopir</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card stat-active">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">
                            {{ $sopirs->getCollection()->where('status', 'aktif')->count() }}
                        </div>
                        <div class="stat-label">Sopir Aktif di Halaman Ini</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="stat-card stat-inactive">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">
                            {{ $sopirs->getCollection()->where('status', 'nonaktif')->count() }}
                        </div>
                        <div class="stat-label">Sopir Nonaktif di Halaman Ini</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR SOPIR --}}
    <div class="main-card">

        <div class="card-heading d-flex justify-content-between align-items-center">
            <div>
                <h5>
                    <i class="fas fa-clipboard-list mr-2 text-success"></i>
                    Daftar Sopir
                </h5>
                <small>Informasi seluruh sopir yang terdaftar dalam sistem.</small>
            </div>

            <span class="badge badge-success px-3 py-2">
                {{ $sopirs->total() }} Data
            </span>
        </div>

        {{-- FILTER --}}
        <div class="filter-area">
            <form method="GET" action="{{ route('admin.sopir.index') }}">
                <div class="row align-items-end">

                    <div class="col-md-5 mb-2">
                        <label>Cari Sopir</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"
                                      style="border-color:#dceee3;border-radius:10px 0 0 10px;color:#059669;">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text"
                                   name="search"
                                   class="form-control"
                                   style="border-radius:0 10px 10px 0;"
                                   value="{{ request('search') }}"
                                   placeholder="Cari NIK, nama atau nomor HP...">
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <label>Status Sopir</label>
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-2">
                        <button type="submit" class="btn btn-search mr-1">
                            <i class="fas fa-search mr-1"></i>
                            Cari Data
                        </button>

                        <a href="{{ route('admin.sopir.index') }}"
                           class="btn btn-reset">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="55">No.</th>
                        <th>NIK</th>
                        <th>Nama Sopir</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                        <th width="145" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sopirs as $sopir)
                        <tr>
                            <td class="number-cell">
                                {{ $sopirs->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="nik-text">
                                    {{ $sopir->nik }}
                                </span>
                            </td>

                            <td>
                                <div class="sopir-name">
                                    {{ $sopir->nama }}
                                </div>
                            </td>

                            <td>
                                <i class="fas fa-phone-alt mr-1 text-success"
                                   style="font-size:10px;"></i>
                                {{ $sopir->no_hp ?: '-' }}
                            </td>

                            <td>
                                @if($sopir->status === 'aktif')
                                    <span class="status-badge status-active">
                                        <span class="status-dot"></span>
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        <span class="status-dot"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.sopir.show', $sopir) }}"
                                   class="action-btn btn-detail"
                                   title="Detail Sopir">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('admin.sopir.edit', $sopir) }}"
                                   class="action-btn btn-edit"
                                   title="Edit Sopir">
                                    <i class="fas fa-pen"></i>
                                </a>

                                @if($sopir->antrians()->doesntExist() && $sopir->truks()->doesntExist())
                                    <form action="{{ route('admin.sopir.destroy', $sopir) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data sopir {{ $sopir->nama }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn btn-delete"
                                                title="Hapus Sopir">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-user-friends"></i>
                                </div>

                                <h6 class="font-weight-bold text-success">
                                    Data Sopir Belum Ditemukan
                                </h6>

                                <p class="text-muted mb-3">
                                    Belum ada data yang sesuai dengan pencarian Anda.
                                </p>

                                <a href="{{ route('admin.sopir.create') }}"
                                   class="btn btn-search">
                                    <i class="fas fa-plus mr-1"></i>
                                    Tambah Sopir
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($sopirs->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap p-3"
                 style="border-top:1px solid #edf5ef;">

                <small class="text-muted mb-2">
                    Menampilkan {{ $sopirs->firstItem() }} sampai
                    {{ $sopirs->lastItem() }} dari {{ $sopirs->total() }} data
                </small>

                <div>
                    {{ $sopirs->appends(request()->query())->links() }}
                </div>
            </div>
        @endif

    </div>

    <div class="text-center mt-3">
        <small style="color:#91a99a;">
            <i class="fas fa-leaf text-success mr-1"></i>
            Manajemen Antrian Truk Sawit
            <span style="color:#f9a8d4;">♥</span>
            Sistem Data Sopir
        </small>
    </div>

</div>

@endsection
