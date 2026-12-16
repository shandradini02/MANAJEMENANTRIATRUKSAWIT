@extends('layouts.apppegawai')

@section('title', 'Detail Timbangan')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="font-weight-bold mb-1">
                Detail Timbangan
            </h4>

            <small class="text-muted">
                Informasi lengkap penimbangan
            </small>

        </div>

        <a href="{{ route('pegawai.timbangan.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left mr-1"></i>

            Kembali

        </a>

    </div>


    <div class="row">

        {{-- DATA ANTRIAN --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-primary text-white">

                    <strong>
                        Informasi Antrian
                    </strong>

                </div>

                <div class="card-body">

                    <table class="table table-borderless mb-0">

                        <tr>

                            <th width="40%">
                                Nomor Antrian
                            </th>

                            <td>
                                {{ $timbangan->antrian->nomor_antrian ?? '-' }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Sopir
                            </th>

                            <td>
                                {{ $timbangan->antrian->sopir->nama ?? '-' }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                NIK Sopir
                            </th>

                            <td>
                                {{ $timbangan->antrian->sopir->nik ?? '-' }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Nomor Polisi
                            </th>

                            <td>
                                {{ $timbangan->antrian->truk->nomor_polisi ?? '-' }}
                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>


        {{-- DATA TIMBANGAN --}}
        <div class="col-md-6">

            <div class="card shadow-sm border-0 mb-4">

                <div class="card-header bg-success text-white">

                    <strong>
                        Hasil Timbangan
                    </strong>

                </div>

                <div class="card-body">

                    <table class="table table-borderless mb-0">

                        <tr>

                            <th width="50%">
                                Berat Masuk
                            </th>

                            <td>
                                {{ number_format($timbangan->berat_masuk, 2, ',', '.') }}
                                kg
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Berat Keluar
                            </th>

                            <td>

                                @if($timbangan->berat_keluar !== null)

                                    {{ number_format($timbangan->berat_keluar, 2, ',', '.') }}
                                    kg

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <th>
                                Berat Bersih
                            </th>

                            <td>

                                @if($timbangan->berat_bersih !== null)

                                    <strong class="text-success">

                                        {{ number_format($timbangan->berat_bersih, 2, ',', '.') }}
                                        kg

                                    </strong>

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <th>
                                Tanggal
                            </th>

                            <td>
                                {{ $timbangan->tanggal_timbang?->format('d/m/Y') }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Jam
                            </th>

                            <td>
                                {{ $timbangan->jam_timbang ?? '-' }}
                            </td>

                        </tr>

                        <tr>

                            <th>
                                Petugas
                            </th>

                            <td>
                                {{ $timbangan->petugas->name ?? '-' }}
                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>


    {{-- KETERANGAN --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">

            <strong>
                Keterangan
            </strong>

        </div>

        <div class="card-body">

            {{ $timbangan->keterangan ?: 'Tidak ada keterangan.' }}

        </div>

    </div>


    <div class="mt-3">

        <a href="{{ route('pegawai.timbangan.edit', $timbangan) }}"
           class="btn btn-warning">

            <i class="fas fa-edit mr-1"></i>

            Edit

        </a>


        <form
            action="{{ route('pegawai.timbangan.destroy', $timbangan) }}"
            method="POST"
            class="d-inline"
            onsubmit="return confirm('Yakin ingin menghapus data ini?')"
        >

            @csrf

            @method('DELETE')

            <button type="submit"
                    class="btn btn-danger">

                <i class="fas fa-trash mr-1"></i>

                Hapus

            </button>

        </form>

    </div>

</div>

@endsection
