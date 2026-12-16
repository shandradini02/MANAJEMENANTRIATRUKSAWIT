@extends('layouts.appadmin')

@section('title', 'Edit Akun')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="font-weight-bold">
            <i class="fas fa-user-edit text-warning mr-2"></i>
            Edit Akun
        </h3>

        <p class="text-muted">
            Perbarui informasi akun pengguna.
        </p>

    </div>


    <div class="card card-warning card-outline">

        <div class="card-header">

            <strong>
                {{ $user->name }}
            </strong>

        </div>


        <form action="{{ route('admin.akun.update', $user->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group">

                    <label>
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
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
                           value="{{ old('email', $user->email) }}"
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

                        <option value="admin"
                            {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        <option value="pegawai"
                            {{ old('role', $user->role) == 'pegawai' ? 'selected' : '' }}>
                            Pegawai
                        </option>

                    </select>

                    @error('role')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <hr>

                <h6 class="font-weight-bold">
                    Ubah Password
                </h6>

                <p class="text-muted small">
                    Kosongkan jika password tidak ingin diubah.
                </p>


                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Password Baru
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Password baru">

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
                                   placeholder="Ulangi password">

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
                        class="btn btn-warning float-right">

                    <i class="fas fa-save mr-1"></i>
                    Simpan Perubahan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection