@extends('layouts.appadmin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- Content Header -->
<div class="content-header">

    <div class="container-fluid">

        <div class="row mb-2">

            <div class="col-sm-6">

                <h1 class="m-0">

                    Dashboard

                </h1>

            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-right">

                    <li class="breadcrumb-item">

                        <a href="{{ route('admin.dashboard') }}">
                            Home
                        </a>

                    </li>

                    <li class="breadcrumb-item active">

                        Dashboard

                    </li>

                </ol>

            </div>

        </div>

    </div>

</div>


<!-- Main Content -->
<section class="content">

    <div class="container-fluid">


        <!-- Welcome -->
        <div class="row">

            <div class="col-12">

                <div class="card">

                    <div class="card-body">

                        <div class="row align-items-center">

                            <div class="col-md-8">

                                <h3 class="mb-2">

                                    Selamat Datang,
                                    <strong>
                                        {{ $user->name }}
                                    </strong>

                                </h3>

                                <p class="text-muted mb-0">

                                    Anda berhasil masuk ke
                                    Sistem Manajemen Antrian Truk Sawit
                                    sebagai Administrator.

                                </p>

                            </div>

                            <div class="col-md-4 text-center">

                                <i class="fas fa-truck-loading text-success"
                                   style="font-size: 90px;"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Information Cards -->
        <div class="row">


            <!-- Login Status -->
            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3>
                            Aktif
                        </h3>

                        <p>
                            Status Login
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-user-check"></i>

                    </div>

                    <span class="small-box-footer">

                        Administrator

                        <i class="fas fa-check ml-1"></i>

                    </span>

                </div>

            </div>


            <!-- System -->
            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-info">

                    <div class="inner">

                        <h3>
                            Online
                        </h3>

                        <p>
                            Sistem Aplikasi
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-server"></i>

                    </div>

                    <span class="small-box-footer">

                        Sistem berjalan normal

                        <i class="fas fa-check-circle ml-1"></i>

                    </span>

                </div>

            </div>


            <!-- Role -->
            <div class="col-lg-4 col-md-6">

                <div class="small-box bg-warning">

                    <div class="inner">

                        <h3>
                            Admin
                        </h3>

                        <p>
                            Hak Akses
                        </p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-user-shield"></i>

                    </div>

                    <span class="small-box-footer text-dark">

                        Administrator

                        <i class="fas fa-shield-alt ml-1"></i>

                    </span>

                </div>

            </div>

        </div>


        <!-- System Information -->
        <div class="row">

            <div class="col-md-8">

                <div class="card card-success">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-info-circle mr-2"></i>

                            Informasi Sistem

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="row">


                            <div class="col-md-6">

                                <strong>

                                    <i class="fas fa-user mr-2 text-success"></i>

                                    Nama Pengguna

                                </strong>

                                <p class="text-muted">

                                    {{ $user->name }}

                                </p>

                                <hr>


                                <strong>

                                    <i class="fas fa-envelope mr-2 text-success"></i>

                                    Email

                                </strong>

                                <p class="text-muted">

                                    {{ $user->email }}

                                </p>

                            </div>


                            <div class="col-md-6">

                                <strong>

                                    <i class="fas fa-user-tag mr-2 text-success"></i>

                                    Role

                                </strong>

                                <p>

                                    <span class="badge badge-success">

                                        Administrator

                                    </span>

                                </p>

                                <hr>


                                <strong>

                                    <i class="fas fa-calendar-alt mr-2 text-success"></i>

                                    Tanggal

                                </strong>

                                <p class="text-muted">

                                    {{ now()->translatedFormat('d F Y') }}

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Quick Info -->
            <div class="col-md-4">

                <div class="card card-success">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-cog mr-2"></i>

                            Sistem

                        </h3>

                    </div>

                    <div class="card-body">

                        <div class="info-box mb-3">

                            <span class="info-box-icon bg-success">

                                <i class="fas fa-check"></i>

                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">

                                    Authentication

                                </span>

                                <span class="info-box-number">

                                    Aktif

                                </span>

                            </div>

                        </div>


                        <div class="info-box mb-0">

                            <span class="info-box-icon bg-info">

                                <i class="fas fa-lock"></i>

                            </span>

                            <div class="info-box-content">

                                <span class="info-box-text">

                                    Keamanan

                                </span>

                                <span class="info-box-number">

                                    Protected

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- Development Notice -->
        <div class="row">

            <div class="col-12">

                <div class="callout callout-success">

                    <h5>

                        <i class="fas fa-code mr-2"></i>

                        Sistem Sedang Dikembangkan

                    </h5>

                    <p class="mb-0">

                        Dashboard dasar sudah aktif.
                        Fitur manajemen lainnya akan ditambahkan
                        secara bertahap setelah sistem autentikasi
                        dan dashboard selesai.

                    </p>

                </div>

            </div>

        </div>


    </div>

</section>

@endsection
