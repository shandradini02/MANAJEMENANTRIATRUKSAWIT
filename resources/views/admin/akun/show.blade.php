@extends('layouts.appadmin')

@section('title', 'Detail Akun')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="font-weight-bold">
            <i class="fas fa-user text-success mr-2"></i>
            Detail Akun
        </h3>

    </div>


    <div class="row">

        <div class="col-md-4">

            <div class="card card-success card-outline">

                <div class="card-body text-center">

                    <div class="mx-auto mb-3"
                         style="
                            width:90px;
                            height:90px;
                            border-radius:50%;
                            background:#28a745;
                            color:white;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            font-size:36px;
                         ">

                        {{ strtoupper(substr($user->name, 0, 1)) }}

                    </div>


                    <h4 class="font-weight-bold">
                        {{ $user->name }}
                    </h4>


                    @if($user->role === 'admin')

                        <span class="badge badge-success">
                            Administrator
                        </span>

                    @else

                        <span class="badge badge-primary">
                            Pegawai
                        </span>

                    @endif

                </div>

            </div>

        </div>


        <div class="col-md-8">

            <div class="card card-success card-outline">

                <div class="card-header">

                    <strong>
                        Informasi Akun
                    </strong>

                </div>


                <div class="card-body">

                    <table class="table table-borderless">

                        <tr>

                            <th width="180">
                                Nama
                            </th>

                            <td>
                                {{ $user->name }}
                            </td>

                        </tr>


                        <tr>

                            <th>
                                Email
                            </th>

                            <td>
                                {{ $user->email }}
                            </td>

                        </tr>


                        <tr>

                            <th>
                                Role
                            </th>

                            <td>

                                @if($user->role === 'admin')

                                    <span class="badge badge-success">
                                        Administrator
                                    </span>

                                @else

                                    <span class="badge badge-primary">
                                        Pegawai
                                    </span>

                                @endif

                            </td>

                        </tr>


                        <tr>

                            <th>
                                Dibuat
                            </th>

                            <td>
                                {{ $user->created_at?->format('d F Y H:i') }}
                            </td>

                        </tr>


                        <tr>

                            <th>
                                Terakhir Diperbarui
                            </th>

                            <td>
                                {{ $user->updated_at?->format('d F Y H:i') }}
                            </td>

                        </tr>

                    </table>

                </div>


                <div class="card-footer">

                    <a href="{{ route('admin.akun.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali

                    </a>


                    <a href="{{ route('admin.akun.edit', $user->id) }}"
                       class="btn btn-warning float-right">

                        <i class="fas fa-edit mr-1"></i>
                        Edit Akun

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection