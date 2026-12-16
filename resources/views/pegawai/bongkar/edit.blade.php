@extends('layouts.apppegawai')

@section('title', 'Edit Bongkar')

@section('content')

<div class="container-fluid">

    <div class="mb-4">

        <h4 class="font-weight-bold mb-1">
            Edit Pembongkaran
        </h4>

        <p class="text-muted">
            Perbarui data proses pembongkaran
        </p>

    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            {{-- INFO ANTRIAN --}}

            <div class="alert alert-light border mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <small class="text-muted">
                            Nomor Antrian
                        </small>

                        <h5 class="font-weight-bold mb-0">

                            {{ $bongkar->antrian->nomor_antrian ?? '-' }}

                        </h5>

                    </div>

                    <div class="col-md-4">

                        <small class="text-muted">
                            Sopir
                        </small>

                        <h6 class="font-weight-bold mb-0">

                            {{ $bongkar->antrian->sopir->nama ?? '-' }}

                        </h6>

                    </div>

                    <div class="col-md-4">

                        <small class="text-muted">
                            Nomor Polisi
                        </small>

                        <h6 class="font-weight-bold mb-0">

                            {{ $bongkar->antrian->truk->nomor_polisi ?? '-' }}

                        </h6>

                    </div>

                </div>

            </div>


            <form
                action="{{ route('pegawai.bongkar.update', $bongkar->id) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                <div class="row">

                    {{-- LOKASI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Lokasi Bongkar
                        </label>

                        <select
                            name="lokasi_id"
                            class="form-control"
                        >

                            <option value="">
                                -- Pilih Lokasi --
                            </option>

                            @foreach($lokasis as $lokasi)

                                <option
                                    value="{{ $lokasi->id }}"
                                    {{ old('lokasi_id', $bongkar->lokasi_id) == $lokasi->id ? 'selected' : '' }}
                                >

                                    {{ $lokasi->nama_lokasi }}

                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- TANGGAL --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Tanggal Bongkar
                        </label>

                        <input
                            type="date"
                            name="tanggal_bongkar"
                            class="form-control"
                            value="{{ old(
                                'tanggal_bongkar',
                                $bongkar->tanggal_bongkar?->format('Y-m-d')
                            ) }}"
                            required
                        >

                    </div>


                    {{-- JAM MULAI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Jam Mulai
                        </label>

                        <input
                            type="time"
                            name="jam_mulai"
                            class="form-control"
                            value="{{ old(
                                'jam_mulai',
                                $bongkar->jam_mulai
                            ) }}"
                        >

                    </div>


                    {{-- JAM SELESAI --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Jam Selesai
                        </label>

                        <input
                            type="time"
                            name="jam_selesai"
                            class="form-control"
                            value="{{ old(
                                'jam_selesai',
                                $bongkar->jam_selesai
                            ) }}"
                        >

                    </div>


                    {{-- STATUS --}}
                    <div class="col-md-6 mb-3">

                        <label class="font-weight-bold">
                            Status
                        </label>

                        <select
                            name="status"
                            class="form-control"
                            required
                        >

                            <option value="menunggu"
                                {{ old('status', $bongkar->status) === 'menunggu' ? 'selected' : '' }}>
                                Menunggu
                            </option>

                            <option value="proses"
                                {{ old('status', $bongkar->status) === 'proses' ? 'selected' : '' }}>
                                Proses
                            </option>

                            <option value="selesai"
                                {{ old('status', $bongkar->status) === 'selesai' ? 'selected' : '' }}>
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
                        >{{ old('keterangan', $bongkar->keterangan) }}</textarea>

                    </div>

                </div>


                <hr>


                <div class="d-flex justify-content-end">

                    <a
                        href="{{ route('pegawai.bongkar.index') }}"
                        class="btn btn-light mr-2"
                    >

                        Batal

                    </a>

                    <button
                        type="submit"
                        class="btn btn-warning"
                    >

                        <i class="fas fa-save mr-1"></i>

                        Update Data

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
