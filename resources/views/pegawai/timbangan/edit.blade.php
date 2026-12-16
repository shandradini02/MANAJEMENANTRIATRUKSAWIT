@extends('layouts.apppegawai')

@section('title', 'Edit Timbangan')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="font-weight-bold mb-1">
                Edit Timbangan
            </h4>

            <small class="text-muted">
                Perbarui data penimbangan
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

        <div class="card-header bg-warning">

            <strong>
                Edit Data Timbangan
            </strong>

        </div>


        <form
            action="{{ route('pegawai.timbangan.update', $timbangan) }}"
            method="POST"
        >

            @csrf

            @method('PUT')


            <div class="card-body">

                {{-- ANTRIAN --}}
                <div class="form-group">

                    <label>
                        Antrian
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $timbangan->antrian->nomor_antrian ?? '-' }}"
                        readonly
                    >

                    <small class="text-muted">

                        Sopir:
                        {{ $timbangan->antrian->sopir->nama ?? '-' }}

                        |
                        
                        Truk:
                        {{ $timbangan->antrian->truk->nomor_polisi ?? '-' }}

                    </small>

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
                                class="form-control"
                                value="{{ old('berat_masuk', $timbangan->berat_masuk) }}"
                                required
                            >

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
                                class="form-control"
                                value="{{ old('berat_keluar', $timbangan->berat_keluar) }}"
                            >

                        </div>

                    </div>

                </div>


                <div class="row">

                    {{-- TANGGAL --}}
                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Tanggal Timbang
                            </label>

                            <input
                                type="date"
                                name="tanggal_timbang"
                                class="form-control"
                                value="{{ old(
                                    'tanggal_timbang',
                                    $timbangan->tanggal_timbang?->format('Y-m-d')
                                ) }}"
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
                                value="{{ old('jam_timbang', $timbangan->jam_timbang) }}"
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
                    >{{ old('keterangan', $timbangan->keterangan) }}</textarea>

                </div>

            </div>


            <div class="card-footer bg-white text-right">

                <a href="{{ route('pegawai.timbangan.index') }}"
                   class="btn btn-secondary">

                    Batal

                </a>

                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-save mr-1"></i>

                    Update Timbangan

                </button>

            </div>

        </form>

    </div>

</div>

@endsection
