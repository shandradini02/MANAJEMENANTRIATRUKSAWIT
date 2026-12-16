<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Antrian;
use App\Models\ModelSopir;
use App\Models\ModelTruk;
use App\Models\ModelLokasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ControllerAntrian 
{
    public function index()
    {
        $antrians = Antrian::with([
            'sopir',
            'truk',
            'lokasi',
        ])->orderByDesc('created_at')->paginate(10);

        return view('pegawai.antrian.index', compact('antrians'));
    }

    public function create()
    {
        $sopirs = ModelSopir::where('status', 'aktif')->get();
        $truks = ModelTruk::where('status', 'aktif')->get();
        $lokasis = ModelLokasi::where('status', 'aktif')->get();

        return view('pegawai.antrian.create', compact(
            'sopirs',
            'truks',
            'lokasis'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_antrian' => [
                'required', 'string', 'max:255',
                'unique:antrians,nomor_antrian',
            ],
            'sopir_id' => [
                'required',
                Rule::exists('sopirs', 'id')->where('status', 'aktif'),
            ],
            'truk_id' => [
                'required',
                Rule::exists('truks', 'id')->where('status', 'aktif'),
            ],
            'lokasi_id' => 'nullable|exists:lokasis,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'status' => [
                'required',
                Rule::in([
                    'menunggu',
                    'dipanggil',
                    'ditimbang',
                    'bongkar',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
            'keterangan' => 'nullable|string',
        ]);

        Antrian::create($data);

        return redirect()
            ->route('pegawai.antrian.index')
            ->with('success', 'Antrian berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $antrian = Antrian::with([
            'sopir',
            'truk',
            'lokasi',
        ])->findOrFail($id);

        return view('pegawai.antrian.show', compact('antrian'));
    }

    public function edit(string $id)
    {
        $antrian = Antrian::findOrFail($id);

        $sopirs = ModelSopir::where('status', 'aktif')
            ->orWhere('id', $antrian->sopir_id)
            ->get();

        $truks = ModelTruk::where('status', 'aktif')
            ->orWhere('id', $antrian->truk_id)
            ->get();

        $lokasis = ModelLokasi::where('status', 'aktif')
            ->orWhere('id', $antrian->lokasi_id)
            ->get();

        return view('pegawai.antrian.edit', compact(
            'antrian',
            'sopirs',
            'truks',
            'lokasis'
        ));
    }

    public function update(Request $request, string $id)
    {
        $antrian = Antrian::findOrFail($id);

        $data = $request->validate([
            'nomor_antrian' => [
                'required', 'string', 'max:255',
                Rule::unique('antrians', 'nomor_antrian')
                    ->ignore($antrian->id),
            ],
            'sopir_id' => 'required|exists:sopirs,id',
            'truk_id' => 'required|exists:truks,id',
            'lokasi_id' => 'nullable|exists:lokasis,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'nullable|date_format:H:i',
            'status' => [
                'required',
                Rule::in([
                    'menunggu',
                    'dipanggil',
                    'ditimbang',
                    'bongkar',
                    'selesai',
                    'dibatalkan',
                ]),
            ],
            'keterangan' => 'nullable|string',
        ]);

        $antrian->update($data);

        return redirect()
            ->route('pegawai.antrian.index')
            ->with('success', 'Antrian berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $antrian = Antrian::findOrFail($id);
        $antrian->delete();

        return redirect()
            ->route('pegawai.antrian.index')
            ->with('success', 'Antrian berhasil dihapus.');
    }
}