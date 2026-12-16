@extends('layouts.apppegawai')

@section('content')
<div class="container-fluid py-3">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit mr-2"></i>Edit Antrian Truk
            </h3>
        </div>

        <form action="{{ route('pegawai.antrian.update', $antrian->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label>Nomor Antrian</label>
                    <input type="text" name="nomor_antrian"
                           class="form-control"
                           value="{{ old('nomor_antrian', $antrian->nomor_antrian) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Nama Sopir</label>
                    <select name="sopir_id" class="form-control" required>
                        @foreach($sopirs as $sopir)
                            <option value="{{ $sopir->id }}"
                                {{ old('sopir_id', $antrian->sopir_id) == $sopir->id ? 'selected' : '' }}>
                                {{ $sopir->nama }} - {{ $sopir->nik }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Truk</label>
                    <select name="truk_id" class="form-control" required>
                        @foreach($truks as $truk)
                            <option value="{{ $truk->id }}"
                                {{ old('truk_id', $antrian->truk_id) == $truk->id ? 'selected' : '' }}>
                                {{ $truk->nomor_polisi }}
                                @if($truk->nomor_lambung)
                                    - {{ $truk->nomor_lambung }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Lokasi Bongkar</label>
                    <select name="lokasi_id" class="form-control">
                        <option value="">-- Tanpa Lokasi --</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}"
                                {{ old('lokasi_id', $antrian->lokasi_id) == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Antrian</label>
                    <input type="date" name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', $antrian->tanggal->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Jam Masuk</label>
                    <input type="time" name="jam_masuk"
                           class="form-control"
                           value="{{ old('jam_masuk', $antrian->jam_masuk ? substr($antrian->jam_masuk, 0, 5) : '') }}">
                </div>

                <div class="form-group">
                    <label>Status Antrian</label>
                    <select name="status" class="form-control" required>
                        @foreach([
                            'menunggu' => 'Menunggu',
                            'dipanggil' => 'Dipanggil',
                            'ditimbang' => 'Ditimbang',
                            'bongkar' => 'Bongkar',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan'
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                {{ old('status', $antrian->status) === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3">{{ old('keterangan', $antrian->keterangan) }}</textarea>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>

                <a href="{{ route('pegawai.antrian.index') }}"
                   class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
7. Blade detail — show.blade.php
Lokasi: resources/views/pegawai/antrian/show.blade.php

blade

@extends('layouts.apppegawai')

@section('content')
<div class="container-fluid py-3">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Detail Antrian Truk</h3>

            <span class="badge badge-primary">
                {{ ucfirst($antrian->status) }}
            </span>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width:30%">Nomor Antrian</th>
                    <td>{{ $antrian->nomor_antrian }}</td>
                </tr>
                <tr>
                    <th>Nama Sopir</th>
                    <td>{{ $antrian->sopir->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>NIK Sopir</th>
                    <td>{{ $antrian->sopir->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor Polisi</th>
                    <td>{{ $antrian->truk->nomor_polisi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor Lambung</th>
                    <td>{{ $antrian->truk->nomor_lambung ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Lokasi Bongkar</th>
                    <td>{{ $antrian->lokasi->nama_lokasi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $antrian->tanggal->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Jam Masuk</th>
                    <td>{{ $antrian->jam_masuk ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $antrian->status)) }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $antrian->keterangan ?? '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="card-footer">
            <a href="{{ route('pegawai.antrian.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <a href="{{ route('pegawai.antrian.edit', $antrian->id) }}"
               class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Antrian
            </a>
        </div>
    </div>
</div>
@endsection