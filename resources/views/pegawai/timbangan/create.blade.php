@extends('layouts.apppegawai')

@section('title', 'Tambah Timbangan')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="font-weight-bold mb-1">
                Tambah Timbangan
            </h4>

            <small class="text-muted">
                Input data penimbangan truk
            </small>

        </div>

        <a href="{{ route('pegawai.timbangan.index') }}"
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


    <div class="card shadow-sm border-0">

        <div class="card-header bg-primary text-white">

            <strong>
                Form Timbangan
            </strong>

        </div>


        <form action="{{ route('pegawai.timbangan.store') }}"
              method="POST">

            @csrf

            <div class="card-body">

                {{-- ANTRIAN --}}
                <div class="form-group">

                    <label>
                        Antrian
                        <span class="text-danger">*</span>
                    </label>

                    <select
                        name="antrian_id"
                        class="form-control @error('antrian_id') is-invalid @enderror"
                        required
                    >

                        <option value="">
                            -- Pilih Antrian --
                        </option>

                        @foreach($antrians as $antrian)

                            <option
                                value="{{ $antrian->id }}"
                                {{ old('antrian_id') == $antrian->id ? 'selected' : '' }}
                            >

                                {{ $antrian->nomor_antrian }}
                                -
                                {{ $antrian->sopir->nama ?? 'Tanpa Sopir' }}
                                -
                                {{ $antrian->truk->nomor_polisi ?? 'Tanpa Truk' }}

                            </option>

                        @endforeach

                    </select>

                    @error('antrian_id')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                <div class="row">

                    {{-- BERAT MASUK --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Berat Masuk (kg)
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="number"
                                name="berat_masuk"
                                step="0.01"
                                min="0"
                                class="form-control @error('berat_masuk') is-invalid @enderror"
                                value="{{ old('berat_masuk') }}"
                                placeholder="Contoh: 15000"
                                required
                            >

                            @error('berat_masuk')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>


                    {{-- BERAT KELUAR --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Berat Keluar (kg)
                            </label>

                            <input
                                type="number"
                                name="berat_keluar"
                                step="0.01"
                                min="0"
                                class="form-control @error('berat_keluar') is-invalid @enderror"
                                value="{{ old('berat_keluar') }}"
                                placeholder="Contoh: 5000"
                            >

                            @error('berat_keluar')

                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>

                            @enderror

                        </div>

                    </div>

                </div>


                <div class="row">

                    {{-- TANGGAL --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Tanggal Timbang
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="tanggal_timbang"
                                class="form-control"
                                value="{{ old('tanggal_timbang', date('Y-m-d')) }}"
                                required
                            >

                        </div>

                    </div>


                    {{-- JAM --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Jam Timbang
                            </label>

                            <input
                                type="time"
                                name="jam_timbang"
                                class="form-control"
                                value="{{ old('jam_timbang', date('H:i')) }}"
                            >

                        </div>

                    </div>

                </div>


                {{-- KETERANGAN --}}
                <div class="form-group">

                    <label>
                        Keterangan
                    </label>

                    <textarea
                        name="keterangan"
                        rows="4"
                        class="form-control"
                        placeholder="Keterangan tambahan..."
                    >{{ old('keterangan') }}</textarea>

                </div>

            </div>


            <div class="card-footer bg-white text-right">

                <a href="{{ route('pegawai.timbangan.index') }}"
                   class="btn btn-secondary">

                    Batal

                </a>

                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save mr-1"></i>

                    Simpan Timbangan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
