@extends('layouts.apppegawai')

@section('title', 'Detail Bongkar')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="font-weight-bold mb-1">
                Detail Pembongkaran
            </h4>

            <p class="text-muted mb-0">
                Informasi lengkap transaksi bongkar
            </p>

        </div>

        <div>

            <a
                href="{{ route('pegawai.bongkar.index') }}"
                class="btn btn-light"
            >

                <i class="fas fa-arrow-left mr-1"></i>

                Kembali

            </a>

            <a
                href="{{ route('pegawai.bongkar.edit', $bongkar->id) }}"
                class="btn btn-warning"
            >

                <i class="fas fa-edit mr-1"></i>

                Edit

            </a>

        </div>

    </div>


    <div class="row">

        {{-- STATUS --}}
        <div class="col-md-4 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center">

                    <div
                        class="mx-auto mb-3 d-flex align-items-center justify-content-center"
                        style="
                            width:90px;
                            height:90px;
                            background:#eef2ff;
                            border-radius:50%;
                        "
                    >

                        <i
                            class="fas fa-truck-loading fa-2x text-primary"
                        ></i>

                    </div>


                    <h5 class="font-weight-bold">
                        Status Bongkar
                    </h5>


                    @if($bongkar->status === 'menunggu')

                        <span class="badge badge-warning px-3 py-2">

                            <i class="fas fa-clock mr-1"></i>

                            Menunggu

                        </span>

                    @elseif($bongkar->status === 'proses')

                        <span class="badge badge-info px-3 py-2">

                            <i class="fas fa-spinner mr-1"></i>

                            Proses

                        </span>

                    @else

                        <span class="badge badge-success px-3 py-2">

                            <i class="fas fa-check mr-1"></i>

                            Selesai

                        </span>

                    @endif

                </div>

            </div>


            {{-- PETUGAS --}}
            <div class="card border-0 shadow-sm mt-3">

                <div class="card-body">

                    <small class="text-muted">
                        Petugas
                    </small>

                    <h6 class="font-weight-bold mt-1">

                        {{ $bongkar->petugas->name ?? '-' }}

                    </h6>

                </div>

            </div>

        </div>


        {{-- DETAIL --}}
        <div class="col-md-8 mb-4">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h5 class="font-weight-bold mb-0">

                        <i class="fas fa-info-circle text-primary mr-2"></i>

                        Informasi Pembongkaran

                    </h5>

                </div>


                <div class="card-body">

                    <div class="row">

                        {{-- NOMOR ANTRIAN --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Nomor Antrian
                            </small>

                            <h5 class="font-weight-bold">

                                {{ $bongkar->antrian->nomor_antrian ?? '-' }}

                            </h5>

                        </div>


                        {{-- SOPIR --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Sopir
                            </small>

                            <h6 class="font-weight-bold">

                                {{ $bongkar->antrian->sopir->nama ?? '-' }}

                            </h6>

                        </div>


                        {{-- TRUK --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Nomor Polisi
                            </small>

                            <h6>

                                <span class="badge badge-dark">

                                    {{ $bongkar->antrian->truk->nomor_polisi ?? '-' }}

                                </span>

                            </h6>

                        </div>


                        {{-- LOKASI --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Lokasi Bongkar
                            </small>

                            <h6 class="font-weight-bold">

                                {{ $bongkar->lokasi->nama_lokasi ?? '-' }}

                            </h6>

                        </div>


                        {{-- TANGGAL --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Tanggal
                            </small>

                            <h6 class="font-weight-bold">

                                {{ $bongkar->tanggal_bongkar
                                    ? $bongkar->tanggal_bongkar->format('d F Y')
                                    : '-' }}

                            </h6>

                        </div>


                        {{-- JAM MULAI --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Jam Mulai
                            </small>

                            <h6 class="font-weight-bold">

                                {{ $bongkar->jam_mulai
                                    ? substr($bongkar->jam_mulai, 0, 5)
                                    : '-' }}

                                WIB

                            </h6>

                        </div>


                        {{-- JAM SELESAI --}}
                        <div class="col-md-6 mb-4">

                            <small class="text-muted">
                                Jam Selesai
                            </small>

                            <h6 class="font-weight-bold">

                                {{ $bongkar->jam_selesai
                                    ? substr($bongkar->jam_selesai, 0, 5)
                                    : '-' }}

                                WIB

                            </h6>

                        </div>


                        {{-- KETERANGAN --}}
                        <div class="col-12">

                            <small class="text-muted">
                                Keterangan
                            </small>

                            <div class="bg-light rounded p-3 mt-1">

                                {{ $bongkar->keterangan ?: 'Tidak ada keterangan.' }}

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection