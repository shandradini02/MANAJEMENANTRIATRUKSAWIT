@extends('layouts.apppegawai')

@section('title', 'Data Sopir')

@section('content')

<style>
    .sopir-page {
        padding: 4px 0;
    }

    .sopir-hero {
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

    .sopir-hero h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .sopir-hero p {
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

    .btn-add-sopir {
        background: white;
        color: #065f46;
        border: none;
        border-radius: 11px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 6px 15px rgba(0,0,0,.12);
    }

    .btn-add-sopir:hover {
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

    .btn-reset {
        min-height: 43px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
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

    .sopir-avatar {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        object-fit: cover;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #047857;
        font-weight: 800;
        font-size: 15px;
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

    .pagination {
        margin-bottom: 0;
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

<div class="sopir-page">

    {{-- HERO --}}
    <div class="sopir-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <h3>Data Sopir</h3>
                    <p>Kelola data sopir pada sistem antrian truk sawit.</p>
                </div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('pegawai.sopir.create') }}" class="btn btn-add-sopir">
                    <i class="fas fa-plus mr-1"></i> Tambah Sopir
                </a>
            </div>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm" style="border-radius:12px;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm" style="border-radius:12px;">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    {{-- FILTER --}}
    <div class="filter-card card">
        <div class="card-body">
            <form method="GET" action="{{ route('pegawai.sopir.index') }}">
                <div class="row align-items-end">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="small font-weight-bold text-muted">Cari Sopir</label>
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
                                   placeholder="Cari NIK, nama, nomor HP, atau alamat...">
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
                            <a href="{{ route('pegawai.sopir.index') }}" class="btn btn-reset">
                                <i class="fas fa-sync-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="table-card card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 font-weight-bold">Daftar Sopir</h5>
                    <small class="text-muted">Total {{ $sopirs->total() }} data sopir</small>
                </div>
                <div>
                    <span class="badge badge-light px-3 py-2">
                        <i class="fas fa-users mr-1 text-success"></i> {{ $sopirs->total() }} Sopir
                    </span>
                </div>
            </div>
        </div>

        @if($sopirs->count())
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="60">No</th>
                            <th>Sopir</th>
                            <th>NIK</th>
                            <th>No. HP</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th width="145">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sopirs as $sopir)
                            <tr>
                                <td>{{ $sopirs->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($sopir->foto)
                                            <img src="{{ asset('storage/' . $sopir->foto) }}"
                                                 class="sopir-avatar mr-3"
                                                 alt="{{ $sopir->nama }}">
                                        @else
                                            <div class="sopir-avatar mr-3">
                                                {{ strtoupper(substr($sopir->nama, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-weight-bold">{{ $sopir->nama }}</div>
                                            <small class="text-muted">ID #{{ $sopir->id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="font-weight-bold">{{ $sopir->nik }}</span>
                                </td>
                                <td>{{ $sopir->no_hp }}</td>
                                <td>{{ Str::limit($sopir->alamat, 30) }}</td>
                                <td>
                                    @if($sopir->status === 'aktif')
                                        <span class="status-active">
                                            <i class="fas fa-check-circle mr-1"></i> Aktif
                                        </span>
                                    @else
                                        <span class="status-inactive">
                                            <i class="fas fa-times-circle mr-1"></i> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('pegawai.sopir.show', $sopir) }}"
                                       class="action-btn action-view"
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('pegawai.sopir.edit', $sopir) }}"
                                       class="action-btn action-edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pegawai.sopir.destroy', $sopir) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus data sopir ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-delete" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan {{ $sopirs->firstItem() }} - {{ $sopirs->lastItem() }} dari {{ $sopirs->total() }} data
                    </small>
                    {{ $sopirs->links() }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h5 class="font-weight-bold">Data sopir belum ditemukan</h5>
                <p class="text-muted">Belum ada data yang sesuai dengan pencarian.</p>
                <a href="{{ route('pegawai.sopir.create') }}" class="btn btn-success" style="border-radius:10px;">
                    <i class="fas fa-plus mr-1"></i> Tambah Sopir
                </a>
            </div>
        @endif
    </div>
</div>

@endsection