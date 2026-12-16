@extends('layouts.apppegawai')

@section('title', 'Detail Sopir')

@section('content')

<style>
    .detail-page {
        max-width: 1050px;
        margin: auto;
    }

    .profile-card {
        border: 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 28px rgba(15,23,42,.08);
    }

    .profile-cover {
        height: 150px;
        background: linear-gradient(135deg,#2563eb,#4f46e5,#db2777);
    }

    .profile-body {
        padding: 0 30px 30px;
    }

    .profile-photo {
        width: 125px;
        height: 125px;
        border-radius: 25px;
        border: 6px solid white;
        margin-top: -62px;
        background: linear-gradient(135deg,#dbeafe,#fce7f3);
        object-fit: cover;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 42px;
        font-weight: 800;
        box-shadow: 0 8px 20px rgba(0,0,0,.12);
    }

    .info-card {
        border: 0;
        border-radius: 17px;
        box-shadow: 0 5px 22px rgba(15,23,42,.06);
    }

    .info-item {
        padding: 15px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .info-item:last-child {
        border-bottom: 0;
    }

    .info-label {
        color: #94a3b8;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .info-value {
        color: #334155;
        font-weight: 600;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
        padding: 6px 12px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 700;
    }

    .btn-edit {
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        border: 0;
        color: white;
        border-radius: 10px;
        padding: 10px 17px;
        font-weight: 600;
    }
</style>

<div class="detail-page">

    <div class="profile-card card">

        <div class="profile-cover"></div>

        <div class="profile-body">

            <div class="d-flex justify-content-between align-items-end flex-wrap">

                <div>

                    @if($sopir->foto)

                        <img src="{{ asset('storage/' . $sopir->foto) }}"
                             class="profile-photo"
                             alt="{{ $sopir->nama }}">

                    @else

                        <div class="profile-photo">

                            {{ strtoupper(substr($sopir->nama, 0, 1)) }}

                        </div>

                    @endif

                    <div class="mt-3">

                        <h3 class="font-weight-bold mb-1">
                            {{ $sopir->nama }}
                        </h3>

                        <p class="text-muted mb-0">
                            <i class="fas fa-id-card mr-1"></i>
                            {{ $sopir->nik }}
                        </p>

                    </div>

                </div>


                <div class="mt-3">

                    <a href="{{ route('pegawai.sopir.edit', $sopir) }}"
                       class="btn btn-edit">

                        <i class="fas fa-edit mr-1"></i>
                        Edit Data

                    </a>

                </div>

            </div>

        </div>

    </div>


    <div class="row mt-4">

        <div class="col-lg-7">

            <div class="info-card card">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="font-weight-bold mb-0">
                        <i class="fas fa-user text-primary mr-2"></i>
                        Informasi Sopir
                    </h5>

                </div>

                <div class="card-body px-4 pt-0">

                    <div class="info-item">

                        <div class="info-label">
                            NIK
                        </div>

                        <div class="info-value">
                            {{ $sopir->nik }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Nama Lengkap
                        </div>

                        <div class="info-value">
                            {{ $sopir->nama }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Nomor HP
                        </div>

                        <div class="info-value">

                            <a href="tel:{{ $sopir->no_hp }}">
                                {{ $sopir->no_hp }}
                            </a>

                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Alamat
                        </div>

                        <div class="info-value">
                            {{ $sopir->alamat }}
                        </div>

                    </div>


                    <div class="info-item">

                        <div class="info-label">
                            Status
                        </div>

                        <div class="info-value">

                            @if($sopir->status === 'aktif')

                                <span class="status-active">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Aktif
                                </span>

                            @else

                                <span class="status-inactive">
                                    <i class="fas fa-times-circle mr-1"></i>
                                    Nonaktif
                                </span>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-lg-5">

            <div class="info-card card">

                <div class="card-header bg-white border-0 p-4">

                    <h5 class="font-weight-bold mb-0">
                        <i class="fas fa-truck text-primary mr-2"></i>
                        Truk Terkait
                    </h5>

                </div>

                <div class="card-body">

                    @forelse($sopir->truk as $truk)

                        <div class="d-flex align-items-center mb-3">

                            <div
                                style="
                                    width:45px;
                                    height:45px;
                                    border-radius:12px;
                                    background:#dbeafe;
                                    color:#2563eb;
                                    display:flex;
                                    align-items:center;
                                    justify-content:center;
                                "
                            >

                                <i class="fas fa-truck"></i>

                            </div>

                            <div class="ml-3">

                                <div class="font-weight-bold">
                                    {{ $truk->nomor_polisi }}
                                </div>

                                <small class="text-muted">
                                    {{ $truk->jenis_truk ?? 'Truk' }}
                                </small>

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-4">

                            <i class="fas fa-truck text-muted fa-2x mb-3"></i>

                            <p class="text-muted mb-0">
                                Belum ada truk yang terhubung.
                            </p>

                        </div>

                    @endforelse

                </div>

            </div>


            <a href="{{ route('pegawai.sopir.index') }}"
               class="btn btn-light btn-block mt-3"
               style="border-radius:10px;">

                <i class="fas fa-arrow-left mr-1"></i>
                Kembali ke Data Sopir

            </a>

        </div>

    </div>

</div>

@endsection