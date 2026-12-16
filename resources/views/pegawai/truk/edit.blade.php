@extends('layouts.apppegawai')

@section('title', 'Edit Truk')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h3 class="font-weight-bold mb-1">
            Edit Data Truk
        </h3>

        <p class="text-muted mb-0">
            Perbarui informasi kendaraan
            <strong>{{ $truk->nomor_polisi }}</strong>.
        </p>

    </div>


    @if($errors->any())

        <div class="alert alert-danger">

            <strong>
                <i class="fas fa-exclamation-circle mr-1"></i>
                Periksa kembali data.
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

                <i class="fas fa-edit text-warning mr-2"></i>

                Edit Informasi Truk

            </h5>

        </div>


        <form action="{{ route('pegawai.truk.update', $truk) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Nomor Polisi
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="nomor_polisi"
                                   value="{{ old('nomor_polisi', $truk->nomor_polisi) }}"
                                   class="form-control @error('nomor_polisi') is-invalid @enderror"
                                   required>

                            @error('nomor_polisi')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Jenis Truk
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="jenis_truk"
                                   value="{{ old('jenis_truk', $truk->jenis_truk) }}"
                                   class="form-control @error('jenis_truk') is-invalid @enderror"
                                   required>

                            @error('jenis_truk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Merk
                            </label>

                            <input type="text"
                                   name="merk"
                                   value="{{ old('merk', $truk->merk) }}"
                                   class="form-control @error('merk') is-invalid @enderror">

                            @error('merk')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Kapasitas
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <input type="number"
                                       name="kapasitas"
                                       value="{{ old('kapasitas', $truk->kapasitas) }}"
                                       class="form-control @error('kapasitas') is-invalid @enderror"
                                       min="0"
                                       step="0.01"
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


                    <div class="col-md-3">

                        <div class="form-group">

                            <label>
                                Tahun
                            </label>

                            <input type="number"
                                   name="tahun"
                                   value="{{ old('tahun', $truk->tahun) }}"
                                   class="form-control @error('tahun') is-invalid @enderror"
                                   min="1900"
                                   max="{{ date('Y') }}">

                            @error('tahun')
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
                                <span class="text-danger">*</span>
                            </label>

                            <select name="status"
                                    class="form-control @error('status') is-invalid @enderror"
                                    required>

                                <option value="aktif"
                                    {{ old('status', $truk->status) === 'aktif' ? 'selected' : '' }}>

                                    Aktif

                                </option>

                                <option value="nonaktif"
                                    {{ old('status', $truk->status) === 'nonaktif' ? 'selected' : '' }}>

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
                                Keterangan
                            </label>

                            <textarea name="keterangan"
                                      rows="4"
                                      class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $truk->keterangan) }}</textarea>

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
                            class="btn btn-warning">

                        <i class="fas fa-save mr-1"></i>
                        Simpan Perubahan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection
