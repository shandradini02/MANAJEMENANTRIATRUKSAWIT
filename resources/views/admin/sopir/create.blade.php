@extends('layouts.appadmin')

@section('title', 'Tambah Sopir')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <h4 class="mb-1">
                <i class="fas fa-user-plus text-primary"></i>
                Tambah Sopir
            </h4>

            <small class="text-muted">
                Tambahkan data sopir baru
            </small>
        </div>

        <a href="{{ route('admin.sopir.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left mr-1"></i>
            Kembali

        </a>

    </div>


    @if($errors->any())

        <div class="alert alert-danger">

            <ul class="mb-0">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="card shadow-sm">

        <div class="card-header">
            <strong>Form Data Sopir</strong>
        </div>

        <form action="{{ route('admin.sopir.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                NIK <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nik"
                                   class="form-control @error('nik') is-invalid @enderror"
                                   value="{{ old('nik') }}"
                                   required>

                            @error('nik')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Nama Sopir <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nama"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   value="{{ old('nama') }}"
                                   required>

                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                No. HP
                            </label>

                            <input type="text"
                                   name="no_hp"
                                   class="form-control"
                                   value="{{ old('no_hp') }}"
                                   placeholder="08xxxxxxxxxx">

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Status <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    class="form-control"
                                    required>

                                <option value="aktif"
                                    {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif"
                                    {{ old('status') === 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="col-md-12">

                        <div class="form-group">

                            <label>
                                Alamat
                            </label>

                            <textarea name="alamat"
                                      rows="3"
                                      class="form-control"
                                      placeholder="Alamat sopir">{{ old('alamat') }}</textarea>

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Foto
                            </label>

                            <input type="file"
                                   name="foto"
                                   class="form-control-file"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted">
                                JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer text-right">

                <a href="{{ route('admin.sopir.index') }}"
                   class="btn btn-secondary mr-2">

                    Batal

                </a>

                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save mr-1"></i>
                    Simpan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
