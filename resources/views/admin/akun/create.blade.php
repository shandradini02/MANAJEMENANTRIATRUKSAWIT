@extends('layouts.appadmin')

@section('title', 'Tambah Akun')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="font-weight-bold">
            <i class="fas fa-user-plus text-success mr-2"></i>
            Tambah Akun
        </h3>

        <p class="text-muted">
            Tambahkan akun administrator atau pegawai.
        </p>

    </div>


    <div class="card card-success card-outline">

        <div class="card-header">
            <strong>Form Akun</strong>
        </div>

        <form action="{{ route('admin.akun.store') }}"
              method="POST">

            @csrf

            <div class="card-body">

                <div class="form-group">

                    <label>
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           required>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="form-group">

                    <label>
                        Role
                    </label>

                    <select name="role"
                            class="form-control @error('role') is-invalid @enderror"
                            required>

                        <option value="">
                            -- Pilih Role --
                        </option>

                        <option value="admin"
                            {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        <option value="pegawai"
                            {{ old('role') == 'pegawai' ? 'selected' : '' }}>
                            Pegawai
                        </option>

                    </select>

                    @error('role')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Minimal 6 karakter"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Konfirmasi Password
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   placeholder="Ulangi password"
                                   required>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer">

                <a href="{{ route('admin.akun.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left mr-1"></i>
                    Kembali

                </a>

                <button type="submit"
                        class="btn btn-success float-right">

                    <i class="fas fa-save mr-1"></i>
                    Simpan Akun

                </button>

            </div>

        </form>

    </div>

</div>

@endsection