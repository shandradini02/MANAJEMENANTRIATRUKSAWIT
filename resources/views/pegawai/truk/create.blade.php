@extends('layouts.apppegawai')

@section('title', 'Tambah Truk')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">

        <h3 class="font-weight-bold mb-1">
            Tambah Truk
        </h3>

        <p class="text-muted mb-0">
            Tambahkan data kendaraan truk baru.
        </p>

    </div>


    {{-- VALIDATION --}}
    @if($errors->any())

        <div class="alert alert-danger">

            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Periksa kembali data yang dimasukkan.
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif


    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <h5 class="font-weight-bold mb-0">

                <i class="fas fa-truck text-primary mr-2"></i>

                Informasi Truk

            </h5>

        </div>


        <form action="{{ route('pegawai.truk.store') }}"
              method="POST">

            @csrf

            <div class="card-body">

                <div class="row">

                    {{-- NOMOR POLISI --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Nomor Polisi
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nomor_polisi"
                                   value="{{ old('nomor_polisi') }}"
                                   class="form-control @error('nomor_polisi') is-invalid @enderror"
                                   placeholder="Contoh: BK 1234 ABC"
                                   maxlength="20"
                                   required>

                            @error('nomor_polisi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- JENIS --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Jenis Truk
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="jenis_truk"
                                   value="{{ old('jenis_truk') }}"
                                   class="form-control @error('jenis_truk') is-invalid @enderror"
                                   placeholder="Contoh: Truk CPO / Dump Truck"
                                   required>

                            @error('jenis_truk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- MERK --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Merk
                            </label>

                            <input type="text"
                                   name="merk"
                                   value="{{ old('merk') }}"
                                   class="form-control @error('merk') is-invalid @enderror"
                                   placeholder="Contoh: Mitsubishi">

                            @error('merk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- KAPASITAS --}}
                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Kapasitas
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <input type="number"
                                       name="kapasitas"
                                       value="{{ old('kapasitas') }}"
                                       class="form-control @error('kapasitas') is-invalid @enderror"
                                       min="0"
                                       step="0.01"
                                       placeholder="10"
                                       required>

                                <div class="input-group-append">

                                    <span class="input-group-text">
                                        Ton
                                    </span>

                                </div>

                            </div>

                            @error('kapasitas')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- TAHUN --}}
                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Tahun
                            </label>

                            <input type="number"
                                   name="tahun"
                                   value="{{ old('tahun') }}"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   min="1900"
                                   max="{{ date('Y') }}"
                                   placeholder="{{ date('Y') }}">

                            @error('tahun')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Status
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    required>

                                <option value="">
                                    -- Pilih Status --
                                </option>

                                <option value="aktif"
                                    {{ old('status') === 'aktif' ? 'selected' : '' }}>

                                    Aktif

                                </option>

                                <option value="nonaktif"
                                    {{ old('status') === 'nonaktif' ? 'selected' : '' }}>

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


                    {{-- KETERANGAN --}}
                    <div class="col-md-12">

                        <div class="form-group">

                            <label>
                                Keterangan
                            </label>

                            <textarea name="keterangan"
                                      rows="4"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="Tambahkan keterangan jika diperlukan...">{{ old('keterangan') }}</textarea>

                            @error('keterangan')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer bg-white">

                <div class="d-flex justify-content-between">

                    <a href="{{ route('pegawai.truk.index') }}"
                       class="btn btn-secondary">

                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali

                    </a>

                    <button type="submit"
                            class="btn btn-primary">

                        <i class="fas fa-save mr-1"></i>
                        Simpan Truk

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection
