@extends('layouts.apppegawai')

@section('title', 'Detail Truk')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="font-weight-bold mb-1">
                Detail Truk
            </h3>

            <p class="text-muted mb-0">
                Informasi lengkap kendaraan.
            </p>

        </div>

        <div>

            <a href="{{ route('pegawai.truk.edit', $truk) }}"
               class="btn btn-warning">

                <i class="fas fa-edit mr-1"></i>
                Edit

            </a>

            <a href="{{ route('pegawai.truk.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left mr-1"></i>
                Kembali

            </a>

        </div>

    </div>


    <div class="row">

        {{-- IDENTITAS --}}
        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-body text-center py-5">

                    <div
                        style="
                            width:90px;
                            height:90px;
                            margin:auto;
                            border-radius:22px;
                            background:linear-gradient(135deg,#4f46e5,#7c3aed);
                            display:flex;
                            align-items:center;
                            justify-content:center;
                        "
                    >

                        <i class="fas fa-truck fa-3x text-white"></i>

                    </div>

                    <h4 class="font-weight-bold mt-4 mb-1">

                        {{ $truk->nomor_polisi }}

                    </h4>

                    <p class="text-muted mb-3">

                        {{ $truk->jenis_truk }}

                    </p>


                    @if($truk->status === 'aktif')

                        <span class="badge badge-success px-3 py-2">

                            <i class="fas fa-check-circle mr-1"></i>
                            Truk Aktif

                        </span>

                    @else

                        <span class="badge badge-secondary px-3 py-2">

                            <i class="fas fa-ban mr-1"></i>
                            Truk Nonaktif

                        </span>

                    @endif

                </div>

            </div>

        </div>


        {{-- INFORMASI --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white">

                    <h5 class="font-weight-bold mb-0">

                        <i class="fas fa-info-circle text-primary mr-2"></i>

                        Informasi Kendaraan

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Nomor Polisi
                            </small>

                            <strong class="h5">
                                {{ $truk->nomor_polisi }}
                            </strong>

                        </div>


                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Jenis Truk
                            </small>

                            <strong>
                                {{ $truk->jenis_truk }}
                            </strong>

                        </div>


                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Merk
                            </small>

                            <strong>
                                {{ $truk->merk ?: '-' }}
                            </strong>

                        </div>


                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Kapasitas
                            </small>

                            <strong>
                                {{ number_format($truk->kapasitas, 2, ',', '.') }}
                                Ton
                            </strong>

                        </div>


                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Tahun
                            </small>

                            <strong>
                                {{ $truk->tahun ?: '-' }}
                            </strong>

                        </div>


                        <div class="col-md-6 mb-4">

                            <small class="text-muted d-block">
                                Status
                            </small>

                            @if($truk->status === 'aktif')

                                <span class="badge badge-success">
                                    Aktif
                                </span>

                            @else

                                <span class="badge badge-secondary">
                                    Nonaktif
                                </span>

                            @endif

                        </div>


                        <div class="col-md-12">

                            <small class="text-muted d-block mb-2">
                                Keterangan
                            </small>

                            <div class="bg-light rounded p-3">

                                {{ $truk->keterangan ?: 'Tidak ada keterangan.' }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- TIMESTAMP --}}
            <div class="card shadow-sm border-0 mt-3">

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6">

                            <small class="text-muted d-block">
                                Dibuat
                            </small>

                            <strong>
                                {{ $truk->created_at?->format('d M Y H:i') ?? '-' }}
                            </strong>

                        </div>

                        <div class="col-md-6">

                            <small class="text-muted d-block">
                                Terakhir diperbarui
                            </small>

                            <strong>
                                {{ $truk->updated_at?->format('d M Y H:i') ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
