@extends('layouts.appadmin')

@section('title', 'Informasi Sistem')

@section('content')

<div class="container-fluid">

    <!-- =========================================================
         HEADER
    ========================================================== -->

    <div class="row mb-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm"
                 style="
                    border-radius: 18px;
                    overflow: hidden;
                 ">

                <div class="card-body p-4">

                    <div class="d-flex align-items-center">

                        <div style="
                            width: 58px;
                            height: 58px;
                            border-radius: 15px;
                            background: linear-gradient(
                                135deg,
                                #28a745,
                                #20c997
                            );
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            margin-right: 18px;
                        ">

                            <i class="fas fa-info-circle fa-2x text-white"></i>

                        </div>

                        <div>

                            <h3 class="mb-1 font-weight-bold">
                                Informasi Sistem
                            </h3>

                            <p class="text-muted mb-0">
                                Informasi mengenai aplikasi Manajemen Antrian Truk Sawit.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         INFORMASI APLIKASI
    ========================================================== -->

    <div class="row">

        <!-- INFORMASI UTAMA -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm"
                 style="border-radius: 18px;">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="font-weight-bold mb-0">

                        <i class="fas fa-desktop text-success mr-2"></i>

                        Tentang Aplikasi

                    </h5>

                </div>

                <div class="card-body px-4 pb-4">

                    <p class="text-muted"
                       style="line-height: 1.8;">

                        <strong>Manajemen Antrian Truk Sawit</strong>
                        merupakan aplikasi berbasis web yang digunakan
                        untuk membantu mengelola proses antrian truk
                        pengangkut sawit secara lebih terstruktur,
                        cepat, dan efisien.

                    </p>

                    <p class="text-muted"
                       style="line-height: 1.8;">

                        Sistem ini dirancang untuk membantu petugas
                        dalam mengelola data operasional serta
                        mempermudah proses pencatatan dan pemantauan
                        aktivitas kendaraan.

                    </p>


                    <div class="row mt-4">

                        <div class="col-md-6 mb-3">

                            <div class="p-3"
                                 style="
                                    background: #f8f9fa;
                                    border-radius: 14px;
                                 ">

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="fas fa-cogs fa-lg text-success"></i>

                                    </div>

                                    <div>

                                        <small class="text-muted d-block">
                                            Sistem
                                        </small>

                                        <strong>
                                            Manajemen Antrian
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="p-3"
                                 style="
                                    background: #f8f9fa;
                                    border-radius: 14px;
                                 ">

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="fas fa-code fa-lg text-success"></i>

                                    </div>

                                    <div>

                                        <small class="text-muted d-block">
                                            Framework
                                        </small>

                                        <strong>
                                            Laravel 13
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="p-3"
                                 style="
                                    background: #f8f9fa;
                                    border-radius: 14px;
                                 ">

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="fas fa-database fa-lg text-success"></i>

                                    </div>

                                    <div>

                                        <small class="text-muted d-block">
                                            Database
                                        </small>

                                        <strong>
                                            MySQL
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>


                        <div class="col-md-6 mb-3">

                            <div class="p-3"
                                 style="
                                    background: #f8f9fa;
                                    border-radius: 14px;
                                 ">

                                <div class="d-flex align-items-center">

                                    <div class="mr-3">

                                        <i class="fas fa-user-shield fa-lg text-success"></i>

                                    </div>

                                    <div>

                                        <small class="text-muted d-block">
                                            Hak Akses
                                        </small>

                                        <strong>
                                            Administrator
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <!-- =====================================================
             STATUS SISTEM
        ====================================================== -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm"
                 style="border-radius: 18px;">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="font-weight-bold mb-0">

                        <i class="fas fa-server text-success mr-2"></i>

                        Status Sistem

                    </h5>

                </div>

                <div class="card-body px-4">

                    <!-- STATUS APLIKASI -->

                    <div class="d-flex align-items-center mb-4">

                        <div style="
                            width: 45px;
                            height: 45px;
                            border-radius: 12px;
                            background: #e8f8ee;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">

                            <i class="fas fa-check-circle text-success"></i>

                        </div>

                        <div class="ml-3">

                            <small class="text-muted d-block">
                                Aplikasi
                            </small>

                            <strong class="text-success">
                                Aktif
                            </strong>

                        </div>

                    </div>


                    <!-- STATUS LOGIN -->

                    <div class="d-flex align-items-center mb-4">

                        <div style="
                            width: 45px;
                            height: 45px;
                            border-radius: 12px;
                            background: #e8f8ee;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">

                            <i class="fas fa-user-check text-success"></i>

                        </div>

                        <div class="ml-3">

                            <small class="text-muted d-block">
                                Pengguna
                            </small>

                            <strong>
                                {{ auth()->user()->name ?? 'Administrator' }}
                            </strong>

                        </div>

                    </div>


                    <!-- ROLE -->

                    <div class="d-flex align-items-center mb-4">

                        <div style="
                            width: 45px;
                            height: 45px;
                            border-radius: 12px;
                            background: #e8f8ee;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">

                            <i class="fas fa-shield-alt text-success"></i>

                        </div>

                        <div class="ml-3">

                            <small class="text-muted d-block">
                                Role
                            </small>

                            <strong>
                                Administrator
                            </strong>

                        </div>

                    </div>


                    <!-- VERSI -->

                    <div class="d-flex align-items-center">

                        <div style="
                            width: 45px;
                            height: 45px;
                            border-radius: 12px;
                            background: #e8f8ee;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                        ">

                            <i class="fas fa-layer-group text-success"></i>

                        </div>

                        <div class="ml-3">

                            <small class="text-muted d-block">
                                Versi Aplikasi
                            </small>

                            <strong>
                                v1.0.0
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         FITUR SISTEM
    ========================================================== -->

    <div class="row mt-4">

        <div class="col-12">

            <div class="card border-0 shadow-sm"
                 style="border-radius: 18px;">

                <div class="card-header bg-white border-0 pt-4 px-4">

                    <h5 class="font-weight-bold mb-0">

                        <i class="fas fa-th-large text-success mr-2"></i>

                        Fitur Sistem

                    </h5>

                </div>

                <div class="card-body px-4 pb-4">

                    <div class="row">

                        <!-- FITUR 1 -->

                        <div class="col-md-4 mb-3">

                            <div class="h-100 p-4"
                                 style="
                                    border: 1px solid #edf0f2;
                                    border-radius: 15px;
                                 ">

                                <i class="fas fa-users fa-2x text-success mb-3"></i>

                                <h6 class="font-weight-bold">
                                    Manajemen Sopir
                                </h6>

                                <p class="text-muted mb-0"
                                   style="font-size: 14px;">

                                    Mengelola data sopir yang
                                    terdaftar pada sistem.

                                </p>

                            </div>

                        </div>


                        <!-- FITUR 2 -->

                        <div class="col-md-4 mb-3">

                            <div class="h-100 p-4"
                                 style="
                                    border: 1px solid #edf0f2;
                                    border-radius: 15px;
                                 ">

                                <i class="fas fa-truck fa-2x text-success mb-3"></i>

                                <h6 class="font-weight-bold">
                                    Antrian Truk
                                </h6>

                                <p class="text-muted mb-0"
                                   style="font-size: 14px;">

                                    Membantu proses pengelolaan
                                    antrian kendaraan secara teratur.

                                </p>

                            </div>

                        </div>


                        <!-- FITUR 3 -->

                        <div class="col-md-4 mb-3">

                            <div class="h-100 p-4"
                                 style="
                                    border: 1px solid #edf0f2;
                                    border-radius: 15px;
                                 ">

                                <i class="fas fa-weight-hanging fa-2x text-success mb-3"></i>

                                <h6 class="font-weight-bold">
                                    Timbangan
                                </h6>

                                <p class="text-muted mb-0"
                                   style="font-size: 14px;">

                                    Mendukung pencatatan proses
                                    penimbangan kendaraan.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- =========================================================
         FOOTER INFO
    ========================================================== -->

    <div class="text-center mt-4 mb-3">

        <small class="text-muted">

            <i class="fas fa-truck mr-1"></i>

            Manajemen Antrian Truk Sawit

            &nbsp; • &nbsp;

            Laravel 13

            &nbsp; • &nbsp;

            v1.0.0

        </small>

    </div>

</div>

@endsection