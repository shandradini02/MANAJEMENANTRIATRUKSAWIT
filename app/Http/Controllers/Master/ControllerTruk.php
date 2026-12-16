<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelTruk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ControllerTruk 
{
    /**
     * Menampilkan daftar truk.
     */
    public function index(Request $request)
    {
        $query = ModelTruk::query();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_polisi', 'like', '%' . $search . '%')
                    ->orWhere('jenis_truk', 'like', '%' . $search . '%')
                    ->orWhere('merk', 'like', '%' . $search . '%');
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $truks = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pegawai.truk.index', compact('truks'));
    }


    /**
     * Form tambah truk.
     */
    public function create()
    {
        return view('pegawai.truk.create');
    }


    /**
     * Simpan truk baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_polisi' => [
                'required',
                'string',
                'max:20',
                'unique:truk,nomor_polisi',
            ],

            'jenis_truk' => [
                'required',
                'string',
                'max:100',
            ],

            'merk' => [
                'nullable',
                'string',
                'max:100',
            ],

            'kapasitas' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tahun' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'status' => [
                'required',
                Rule::in([
                    'aktif',
                    'nonaktif',
                ]),
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        // Normalisasi nomor polisi
        $validated['nomor_polisi'] = strtoupper(
            preg_replace('/\s+/', ' ', trim($validated['nomor_polisi']))
        );

        ModelTruk::create($validated);

        return redirect()
            ->route('pegawai.truk.index')
            ->with('success', 'Data truk berhasil ditambahkan.');
    }


    /**
     * Menampilkan detail truk.
     */
    public function show(ModelTruk $truk)
    {
        return view('pegawai.truk.show', compact('truk'));
    }


    /**
     * Form edit truk.
     */
    public function edit(ModelTruk $truk)
    {
        return view('pegawai.truk.edit', compact('truk'));
    }


    /**
     * Update data truk.
     */
    public function update(Request $request, ModelTruk $truk)
    {
        $validated = $request->validate([
            'nomor_polisi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('truk', 'nomor_polisi')
                    ->ignore($truk->id),
            ],

            'jenis_truk' => [
                'required',
                'string',
                'max:100',
            ],

            'merk' => [
                'nullable',
                'string',
                'max:100',
            ],

            'kapasitas' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tahun' => [
                'nullable',
                'integer',
                'min:1900',
                'max:' . date('Y'),
            ],

            'status' => [
                'required',
                Rule::in([
                    'aktif',
                    'nonaktif',
                ]),
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:500',
            ],
        ]);

        $validated['nomor_polisi'] = strtoupper(
            preg_replace('/\s+/', ' ', trim($validated['nomor_polisi']))
        );

        $truk->update($validated);

        return redirect()
            ->route('pegawai.truk.index')
            ->with('success', 'Data truk berhasil diperbarui.');
    }


    /**
     * Hapus truk.
     */
    public function destroy(ModelTruk $truk)
    {
        $truk->delete();

        return redirect()
            ->route('pegawai.truk.index')
            ->with('success', 'Data truk berhasil dihapus.');
    }
}
