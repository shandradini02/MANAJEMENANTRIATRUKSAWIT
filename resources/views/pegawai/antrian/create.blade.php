@extends('layouts.apppegawai')

@section('content')
<div class="container-fluid py-3">

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-plus-circle mr-2"></i>Tambah Antrian Truk
            </h3>
        </div>

        <form action="{{ route('pegawai.antrian.store') }}" method="POST">
            @csrf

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
                           value="{{ old('nomor_antrian') }}"
                           placeholder="Contoh: ANT-001" required>
                </div>

                <div class="form-group">
                    <label>Nama Sopir</label>
                    <select name="sopir_id" class="form-control" required>
                        <option value="">-- Pilih Sopir --</option>
                        @foreach($sopirs as $sopir)
                            <option value="{{ $sopir->id }}"
                                {{ old('sopir_id') == $sopir->id ? 'selected' : '' }}>
                                {{ $sopir->nama }} - {{ $sopir->nik }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Truk</label>
                    <select name="truk_id" class="form-control" required>
                        <option value="">-- Pilih Truk --</option>
                        @foreach($truks as $truk)
                            <option value="{{ $truk->id }}"
                                {{ old('truk_id') == $truk->id ? 'selected' : '' }}>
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
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}"
                                {{ old('lokasi_id') == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Antrian</label>
                    <input type="date" name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal', date('Y-m-d')) }}"
                           required>
                </div>

                <div class="form-group">
                    <label>Jam Masuk</label>
                    <input type="time" name="jam_masuk"
                           class="form-control"
                           value="{{ old('jam_masuk') }}">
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
                                {{ old('status', 'menunggu') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control"
                              rows="3">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Antrian
                </button>

                <a href="{{ route('pegawai.antrian.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection