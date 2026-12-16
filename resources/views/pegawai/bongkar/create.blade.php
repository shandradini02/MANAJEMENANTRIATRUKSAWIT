@extends('layouts.apppegawai')

@section('title', 'Tambah Bongkar')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h4 class="font-weight-bold mb-1">
            Tambah Pembongkaran
        </h4>

        <p class="text-muted">
            Buat transaksi pembongkaran baru
        </p>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <form
                action="{{ route('pegawai.bongkar.store') }}"
                method="POST"
            >

                @csrf


                <div class="row">

                    {{-- ANTRIAN --}}
                    <div class="col-md-12 mb-4">

                        <label class="font-weight-bold">

                            Nomor Antrian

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

                                    —
                                    {{ $antrian->sopir->nama ?? '-' }}

                                    —
                                    {{ $antrian->truk->nomor_polisi ?? '-' }}

                                </option>

                            @endforeach

                        </select>

                        @error('antrian_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                        <small class="text-muted">
                            Hanya antrian yang siap untuk proses bongkar yang ditampilkan.
                        </small>

                    </div>


                    {{-- LOKASI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Lokasi Bongkar
                        </label>

                        <select
                            name="lokasi_id"
                            class="form-control @error('lokasi_id') is-invalid @enderror"
                        >

                            <option value="">
                                -- Pilih Lokasi --
                            </option>

                            @foreach($lokasis as $lokasi)

                                <option
                                    value="{{ $lokasi->id }}"
                                    {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}
                                >

                                    {{ $lokasi->nama_lokasi }}

                                </option>

                            @endforeach

                        </select>

                        @error('lokasi_id')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- TANGGAL --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">

                            Tanggal Bongkar

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="date"
                            name="tanggal_bongkar"
                            class="form-control @error('tanggal_bongkar') is-invalid @enderror"
                            value="{{ old('tanggal_bongkar', date('Y-m-d')) }}"
                            required
                        >

                        @error('tanggal_bongkar')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- JAM MULAI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Jam Mulai
                        </label>

                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control @error('jam_mulai') is-invalid @enderror"
                            value="{{ old('jam_mulai') }}"
                        >

                        @error('jam_mulai')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- JAM SELESAI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Jam Selesai
                        </label>

                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control @error('jam_selesai') is-invalid @enderror"
                            value="{{ old('jam_selesai') }}"
                        >

                        @error('jam_selesai')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">

                            Status

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            name="status"
                            class="form-control"
                            required
                        >

                            <option value="menunggu"
                                {{ old('status', 'menunggu') === 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="proses"
                                {{ old('status') === 'proses' ? 'selected' : '' }}>
                                Proses
                            </option>

                            <option value="selesai"
                                {{ old('status') === 'selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>

                        </select>

                    </div>


                    {{-- KETERANGAN --}}
                    <div class="col-md-12 mb-3">

                        <label class="font-weight-bold">
                            Keterangan
                        </label>

                        <textarea
                            name="keterangan"
                            rows="4"
                            class="form-control"
                            placeholder="Keterangan pembongkaran..."
                        >{{ old('keterangan') }}</textarea>

                    </div>

                </div>


                <hr>


                <div class="d-flex justify-content-end">

                    <a
                        href="{{ route('pegawai.bongkar.index') }}"
                        class="btn btn-light mr-2"
                    >

                        <i class="fas fa-arrow-left mr-1"></i>

                        Kembali

                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >

                        <i class="fas fa-save mr-1"></i>

                        Simpan Bongkar

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection