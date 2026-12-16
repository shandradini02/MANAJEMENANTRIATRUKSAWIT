@extends('layouts.appadmin')

@section('title', 'Detail Sopir')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">
                <i class="fas fa-user-tie text-primary"></i>
                Detail Sopir
            </h4>
        </div>

        <a href="{{ route('admin.sopir.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left mr-1"></i>
            Kembali

        </a>

    </div>


    <div class="row">

        {{-- PROFIL --}}
        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-body text-center">

                    @if($sopir->foto)

                        <img src="{{ asset('storage/' . $sopir->foto) }}"
                             class="img-fluid rounded-circle mb-3"
                             style="width:120px;height:120px;object-fit:cover;">

                    @else

                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary text-white"
                             style="width:120px;height:120px;font-size:48px;">

                            {{ strtoupper(substr($sopir->nama, 0, 1)) }}

                        </div>

                    @endif


                    <h4>
                        {{ $sopir->nama }}
                    </h4>


                    @if($sopir->status === 'aktif')

                        <span class="badge badge-success">
                            Aktif
                        </span>

                    @else

                        <span class="badge badge-secondary">
                            Nonaktif
                        </span>

                    @endif

                </div>


                <div class="card-body border-top">

                    <table class="table table-sm">

                        <tr>
                            <th>NIK</th>
                            <td>{{ $sopir->nik }}</td>
                        </tr>

                        <tr>
                            <th>No. HP</th>
                            <td>{{ $sopir->no_hp ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>Alamat</th>
                            <td>{{ $sopir->alamat ?? '-' }}</td>
                        </tr>

                    </table>

                </div>

            </div>

        </div>


        {{-- TRUK --}}
        <div class="col-md-7">

            <div class="card shadow-sm">

                <div class="card-header">

                    <strong>
                        <i class="fas fa-truck mr-1"></i>
                        Truk Terkait
                    </strong>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table table-hover mb-0">

                            <thead>

                                <tr>
                                    <th>No. Polisi</th>
                                    <th>No. Lambung</th>
                                    <th>Jenis</th>
                                    <th>Status</th>
                                </tr>

                            </thead>

                            <tbody>

                                @forelse($sopir->truks as $truk)

                                    <tr>

                                        <td>
                                            {{ $truk->nomor_polisi }}
                                        </td>

                                        <td>
                                            {{ $truk->nomor_lambung ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $truk->jenis_truk ?? '-' }}
                                        </td>

                                        <td>

                                            @if($truk->status === 'aktif')

                                                <span class="badge badge-success">
                                                    Aktif
                                                </span>

                                            @else

                                                <span class="badge badge-secondary">
                                                    Nonaktif
                                                </span>

                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="4"
                                            class="text-center text-muted py-3">

                                            Belum ada truk terkait.

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
