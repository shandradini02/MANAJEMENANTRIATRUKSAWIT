@extends('layouts.apppegawai')

@section('title', 'Tambah Sopir')

@section('content')

<style>
    .form-page {
        max-width: 1050px;
        margin: auto;
    }

    .form-header {
        background: linear-gradient(135deg,#2563eb,#4f46e5,#db2777);
        border-radius: 20px;
        padding: 25px;
        color: white;
        margin-bottom: 20px;
    }

    .form-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 6px 25px rgba(15,23,42,.07);
    }

    .form-card .card-header {
        background: white;
        border-bottom: 1px solid #eef2f7;
        padding: 20px 24px;
    }

    .form-card .card-body {
        padding: 25px;
    }

    .form-control {
        min-height: 44px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .form-control:focus,
    .custom-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.10);
    }

    .custom-select {
        min-height: 44px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }

    .required {
        color: #e11d48;
    }

    .btn-save {
        background: linear-gradient(135deg,#2563eb,#4f46e5);
        border: 0;
        border-radius: 10px;
        color: white;
        font-weight: 700;
        padding: 11px 20px;
    }

    .btn-back {
        border-radius: 10px;
        padding: 11px 20px;
        font-weight: 600;
    }

    .photo-preview {
        width: 105px;
        height: 105px;
        border-radius: 18px;
        background: linear-gradient(135deg,#dbeafe,#fce7f3);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #4f46e5;
        font-size: 35px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
</style>

<div class="form-page">

    <div class="form-header">

        <div class="d-flex align-items-center">

            <div class="mr-3"
                 style="
                    width:55px;
                    height:55px;
                    border-radius:15px;
                    background:rgba(255,255,255,.18);
                    display:flex;
                    align-items:center;
                    justify-content:center;
                 ">

                <i class="fas fa-user-plus fa-lg"></i>

            </div>

            <div>

                <h3 class="mb-1 font-weight-bold">
                    Tambah Sopir
                </h3>

                <p class="mb-0">
                    Tambahkan data sopir baru ke sistem.
                </p>

            </div>

        </div>

    </div>


    @if($errors->any())

        <div class="alert alert-danger border-0 shadow-sm"
             style="border-radius:12px;">

            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Periksa kembali data:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <form action="{{ route('pegawai.sopir.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-card card">

            <div class="card-header">

                <h5 class="mb-1 font-weight-bold">
                    <i class="fas fa-id-card text-primary mr-2"></i>
                    Informasi Sopir
                </h5>

                <small class="text-muted">
                    Isi informasi sopir dengan lengkap dan benar.
                </small>

            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                NIK
                                <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="nik"
                                   value="{{ old('nik') }}"
                                   class="form-control @error('nik') is-invalid @enderror"
                                   placeholder="Masukkan NIK sopir">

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
                                Nama Lengkap
                                <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="nama"
                                   value="{{ old('nama') }}"
                                   class="form-control @error('nama') is-invalid @enderror"
                                   placeholder="Masukkan nama lengkap">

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
                                Nomor HP
                                <span class="required">*</span>
                            </label>

                            <input type="text"
                                   name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   class="form-control @error('no_hp') is-invalid @enderror"
                                   placeholder="Contoh: 081234567890">

                            @error('no_hp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Status
                                <span class="required">*</span>
                            </label>

                            <select name="status"
                                    class="custom-select @error('status') is-invalid @enderror">

                                <option value="">
                                    Pilih Status
                                </option>

                                <option value="aktif"
                                    {{ old('status') == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>

                                <option value="nonaktif"
                                    {{ old('status') == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-12">

                        <div class="form-group">

                            <label>
                                Alamat
                                <span class="required">*</span>
                            </label>

                            <textarea name="alamat"
                                      rows="4"
                                      class="form-control @error('alamat') is-invalid @enderror"
                                      placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>

                            @error('alamat')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>Foto Sopir</label>

                            <div class="photo-preview"
                                 id="photoPreview">

                                <i class="fas fa-camera"></i>

                            </div>

                            <input type="file"
                                   name="foto"
                                   id="foto"
                                   class="form-control-file @error('foto') is-invalid @enderror"
                                   accept=".jpg,.jpeg,.png,.webp">

                            <small class="text-muted d-block mt-2">
                                JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                            </small>

                            @error('foto')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer bg-white border-0 p-4">

                <div class="d-flex justify-content-end">

                    <a href="{{ route('pegawai.sopir.index') }}"
                       class="btn btn-light btn-back mr-2">

                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            class="btn btn-save">

                        <i class="fas fa-save mr-1"></i>
                        Simpan Sopir

                    </button>

                </div>

            </div>

        </div>

    </form>

</div>


<script>
    document.getElementById('foto').addEventListener('change', function(event) {

        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                preview.innerHTML =
                    '<img src="' + e.target.result + '" alt="Preview Foto">';

            };

            reader.readAsDataURL(file);

        } else {

            preview.innerHTML =
                '<i class="fas fa-camera"></i>';

        }

    });
</script>

@endsection