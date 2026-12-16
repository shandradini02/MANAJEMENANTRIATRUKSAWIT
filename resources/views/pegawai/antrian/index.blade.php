@extends('layouts.apppegawai')

@section('title', 'Data Antrian Truk')

@section('content')

<style>
    .antrian-page {
        padding: 4px 0;
    }

    .antrian-hero {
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

    .antrian-hero h3 {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .antrian-hero p {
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

    .btn-add-antrian {
        background: white;
        color: #065f46;
        border: none;
        border-radius: 11px;
        padding: 11px 18px;
        font-weight: 700;
        box-shadow: 0 6px 15px rgba(0,0,0,.12);
    }

    .btn-add-antrian:hover {
        color: #047857;
        transform: translateY(-1px);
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

    /* Badge Custom Status */
    .badge-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }
    .badge-menunggu { background: #f1f5f9; color: #475569; }
    .badge-dipanggil { background: #dbeafe; color: #1d4ed8; }
    .badge-ditimbang { background: #e0f2fe; color: #0284c7; }
    .badge-bongkar { background: #fef3c7; color: #b45309; }
    .badge-selesai { background: #dcfce7; color: #15803d; }
    .badge-dibatalkan { background: #fee2e2; color: #b91c1c; }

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

<div class="antrian-page container-fluid py-3">

    {{-- HERO HEADER --}}
    <div class="antrian-hero">
        <div class="d-flex align-items-center justify-content-between flex-wrap">
            <div class="d-flex align-items-center">
                <div class="hero-icon mr-3">
                    <i class="fas fa-list-ol"></i>
                </div>
                <div>
                    <h3>Data Antrian Truk</h3>
                    <p>Manajemen antrian truk sawit.</p>
                </div>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('pegawai.antrian.create') }}" class="btn btn-add-antrian">
                    <i class="fas fa-plus mr-1"></i> Tambah Antrian
                </a>
            </div>
        </div>
    </div>

    {{-- FLASH MESSAGE --}}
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
                <i class="fas fa-exclamation-circle mr-1"></i> Periksa kembali data yang dimasukkan.
            </strong>
        </div>
    @endif

    {{-- TABLE CARD --}}
    <div class="table-card card">
        <div class="card-header">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-1 font-weight-bold">Daftar Antrian</h5>
                    <small class="text-muted">Total {{ $antrians->total() ?? 0 }} data antrian</small>
                </div>
                <div>
                    <span class="badge badge-light px-3 py-2">
                        <i class="fas fa-list-ol mr-1 text-success"></i> {{ $antrians->total() ?? 0 }} Antrian
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th>Nomor Antrian</th>
                            <th>Sopir</th>
                            <th>Nomor Polisi</th>
                            <th>Lokasi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th width="160" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($antrians as $antrian)
                            <tr>
                                <td>{{ $antrians->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="font-weight-bold text-dark">{{ $antrian->nomor_antrian }}</span>
                                </td>
                                <td>{{ $antrian->sopir->nama ?? '-' }}</td>
                                <td>
                                    <span class="font-weight-bold">{{ $antrian->truk->nomor_polisi ?? '-' }}</span>
                                </td>
                                <td>{{ $antrian->lokasi->nama_lokasi ?? '-' }}</td>
                                <td>{{ $antrian->tanggal->format('d-m-Y') }}</td>
                                <td>
                                    @php
                                        $statusClass = match($antrian->status) {
                                            'menunggu' => 'badge-menunggu',
                                            'dipanggil' => 'badge-dipanggil',
                                            'ditimbang' => 'badge-ditimbang',
                                            'bongkar' => 'badge-bongkar',
                                            'selesai' => 'badge-selesai',
                                            'dibatalkan' => 'badge-dibatalkan',
                                            default => 'badge-menunggu',
                                        };
                                    @endphp
                                    <span class="badge-status {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $antrian->status)) }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('pegawai.antrian.show', $antrian->id) }}"
                                       class="action-btn action-view" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pegawai.antrian.edit', $antrian->id) }}"
                                       class="action-btn action-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('pegawai.antrian.destroy', $antrian->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus antrian ini?')">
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
                                <td colspan="8">
                                    <div class="empty-state">
                                        <div class="empty-icon">
                                            <i class="fas fa-list-ol"></i>
                                        </div>
                                        <h5 class="font-weight-bold">Belum ada data antrian</h5>
                                        <p class="text-muted">Belum ada data antrian truk yang tersedia saat ini.</p>
                                        <a href="{{ route('pegawai.antrian.create') }}"
                                           class="btn btn-success"
                                           style="border-radius:10px;">
                                            <i class="fas fa-plus mr-1"></i> Tambah Antrian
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
        @if($antrians->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <small class="text-muted mb-2 mb-md-0">
                        Menampilkan
                        {{ $antrians->firstItem() ?? 0 }}
                        -
                        {{ $antrians->lastItem() ?? 0 }}
                        dari
                        {{ $antrians->total() }}
                        data
                    </small>
                    {{ $antrians->links() }}
                </div>
            </div>
        @endif
    </div>

</div>

@endsection