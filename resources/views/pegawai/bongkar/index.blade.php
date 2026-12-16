@extends('layouts.apppegawai')

@section('title', 'Data Bongkar')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold mb-1 text-success">
                <i class="fas fa-truck-loading mr-2"></i>Data Bongkar
            </h4>
            <p class="text-muted mb-0">
                Kelola proses pembongkaran truk sawit
            </p>
        </div>

        <a href="{{ route('pegawai.bongkar.create') }}" class="btn btn-success shadow-sm">
            <i class="fas fa-plus mr-1"></i> Tambah Bongkar
        </a>
    </div>

    {{-- SUCCESS ALERT --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- FILTER CARD --}}
    <div class="card border-0 shadow-sm mb-4" style="border-top: 3px solid #28a745 !important;">
        <div class="card-body">
            <form action="{{ route('pegawai.bongkar.index') }}" method="GET">
                <div class="row align-items-end">

                    {{-- SEARCH --}}
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small">Pencarian</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-success text-white border-0">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="text" name="search" class="form-control bg-light border-0" placeholder="Nomor antrian, sopir, polisi..." value="{{ request('search') }}">
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small">Status</label>
                        <select name="status" class="form-control bg-light border-0">
                            <option value="">Semua Status</option>
                            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    {{-- TANGGAL --}}
                    <div class="col-md-3 mb-3 mb-md-0">
                        <label class="font-weight-bold text-dark small">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control bg-light border-0" value="{{ request('tanggal') }}">
                    </div>

                    {{-- BUTTONS --}}
                    <div class="col-md-2">
                        <div class="d-flex">
                            <button type="submit" class="btn btn-success mr-2 flex-grow-1 shadow-sm">
                                <i class="fas fa-filter mr-1"></i> Filter
                            </button>
                            <a href="{{ route('pegawai.bongkar.index') }}" class="btn btn-outline-success" title="Reset Filter">
                                <i class="fas fa-sync"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- TABLE CARD --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom border-light py-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="font-weight-bold mb-0 text-dark">
                        <i class="fas fa-list text-success mr-2"></i>Daftar Pembongkaran
                    </h5>
                    <small class="text-muted">
                        Total {{ $bongkars->total() }} data pembongkaran
                    </small>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #e8f5e9;" class="text-success">
                        <tr>
                            <th class="border-0">No</th>
                            <th class="border-0">Antrian</th>
                            <th class="border-0">Sopir</th>
                            <th class="border-0">Truk</th>
                            <th class="border-0">Lokasi</th>
                            <th class="border-0">Tanggal</th>
                            <th class="border-0">Waktu</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>

                    @forelse($bongkars as $item)
                        <tr>
                            <td class="align-middle">{{ $bongkars->firstItem() + $loop->index }}</td>

                            {{-- NOMOR ANTRIAN --}}
                            <td class="align-middle">
                                <span class="badge badge-success px-2 py-1">
                                    {{ $item->antrian->nomor_antrian ?? '-' }}
                                </span>
                            </td>

                            {{-- SOPIR --}}
                            <td class="align-middle">
                                <strong>{{ $item->antrian->sopir->nama ?? '-' }}</strong>
                            </td>

                            {{-- TRUK --}}
                            <td class="align-middle">
                                <span class="badge badge-dark px-2 py-1">
                                    {{ $item->antrian->truk->nomor_polisi ?? '-' }}
                                </span>
                            </td>

                            {{-- LOKASI --}}
                            <td class="align-middle">
                                {{ $item->lokasi->nama_lokasi ?? $item->antrian->lokasi->nama_lokasi ?? '-' }}
                            </td>

                            {{-- TANGGAL --}}
                            <td class="align-middle">
                                {{ $item->tanggal_bongkar ? $item->tanggal_bongkar->format('d/m/Y') : '-' }}
                            </td>

                            {{-- JAM --}}
                            <td class="align-middle">
                                <div>
                                    <small class="text-muted">Mulai:</small>
                                    <strong>{{ $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '-' }}</strong>
                                </div>
                                @if($item->jam_selesai)
                                    <small class="text-success font-weight-bold">
                                        Selesai: {{ substr($item->jam_selesai, 0, 5) }}
                                    </small>
                                @endif
                            </td>

                            {{-- STATUS --}}
                            <td class="align-middle">
                                @if($item->status === 'menunggu')
                                    <span class="badge badge-warning text-white">
                                        <i class="fas fa-clock mr-1"></i>Menunggu
                                    </span>
                                @elseif($item->status === 'proses')
                                    <span class="badge badge-info">
                                        <i class="fas fa-spinner fa-spin mr-1"></i>Proses
                                    </span>
                                @elseif($item->status === 'selesai')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check mr-1"></i>Selesai
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="align-middle text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('pegawai.bongkar.show', $item->id) }}" class="btn btn-sm btn-outline-success" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('pegawai.bongkar.edit', $item->id) }}" class="btn btn-sm btn-warning text-white" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('pegawai.bongkar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="fas fa-truck-loading fa-3x text-success opacity-50 mb-3"></i>
                                <h5 class="text-muted">Belum ada data bongkar</h5>
                                <p class="text-muted small">Belum terdapat proses pembongkaran saat ini.</p>
                                <a href="{{ route('pegawai.bongkar.create') }}" class="btn btn-success btn-sm mt-2">
                                    <i class="fas fa-plus mr-1"></i> Tambah Bongkar
                                </a>
                            </td>
                        </tr>
                    @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        @if($bongkars->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $bongkars->links() }}
            </div>
        @endif
    </div>

</div>

@endsection