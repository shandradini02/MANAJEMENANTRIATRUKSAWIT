<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ModelTimbangan;
use App\Models\ModelAntrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerTimbangan 
{
    /**
     * Menampilkan daftar timbangan.
     */
    public function index(Request $request)
    {
        $query = ModelTimbangan::with([
            'antrian.sopir',
            'antrian.truk',
            'petugas'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pencarian
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('antrian', function ($q) use ($search) {

                $q->where('nomor_antrian', 'like', "%{$search}%");

            });

        }


        /*
        |--------------------------------------------------------------------------
        | Filter tanggal
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tanggal')) {

            $query->whereDate(
                'tanggal_timbang',
                $request->tanggal
            );

        }


        $timbangans = $query
            ->latest('tanggal_timbang')
            ->latest('jam_timbang')
            ->paginate(10)
            ->withQueryString();


        return view(
            'pegawai.timbangan.index',
            compact('timbangans')
        );
    }


    /**
     * Form tambah timbangan.
     */
    public function create()
    {
        /*
        |--------------------------------------------------------------------------
        | Ambil antrian yang belum mempunyai timbangan
        |--------------------------------------------------------------------------
        */

        $antrians = ModelAntrian::with([
                'sopir',
                'truk'
            ])
            ->whereNotIn('id', function ($query) {

                $query->select('antrian_id')
                    ->from('timbangans');

            })
            ->whereNotIn('status', [
                'selesai',
                'dibatalkan'
            ])
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'asc')
            ->get();


        return view(
            'pegawai.timbangan.create',
            compact('antrians')
        );
    }


    /**
     * Simpan timbangan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'antrian_id' => [
                'required',
                'exists:antrians,id',
                'unique:timbangans,antrian_id',
            ],

            'berat_masuk' => [
                'required',
                'numeric',
                'min:0',
            ],

            'berat_keluar' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'tanggal_timbang' => [
                'required',
                'date',
            ],

            'jam_timbang' => [
                'nullable',
                'date_format:H:i',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Validasi berat
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('berat_keluar') &&
            (float) $request->berat_keluar > (float) $request->berat_masuk
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'berat_keluar' =>
                        'Berat keluar tidak boleh lebih besar dari berat masuk.'
                ]);

        }


        /*
        |--------------------------------------------------------------------------
        | Hitung berat bersih
        |--------------------------------------------------------------------------
        */

        $beratMasuk = (float) $request->berat_masuk;

        $beratKeluar = $request->filled('berat_keluar')
            ? (float) $request->berat_keluar
            : null;

        $beratBersih = $beratKeluar !== null
            ? $beratMasuk - $beratKeluar
            : null;


        /*
        |--------------------------------------------------------------------------
        | Simpan
        |--------------------------------------------------------------------------
        */

        ModelTimbangan::create([

            'antrian_id' => $validated['antrian_id'],

            'berat_masuk' => $beratMasuk,

            'berat_keluar' => $beratKeluar,

            'berat_bersih' => $beratBersih,

            'tanggal_timbang' =>
                $validated['tanggal_timbang'],

            'jam_timbang' =>
                $validated['jam_timbang'] ?? now()->format('H:i'),

            'petugas_id' => Auth::id(),

            'keterangan' =>
                $validated['keterangan'] ?? null,

        ]);


        return redirect()
            ->route('pegawai.timbangan.index')
            ->with(
                'success',
                'Data timbangan berhasil ditambahkan.'
            );
    }


    /**
     * Detail timbangan.
     */
    public function show(ModelTimbangan $timbangan)
    {
        $timbangan->load([
            'antrian.sopir',
            'antrian.truk',
            'antrian.lokasi',
            'petugas'
        ]);

        return view(
            'pegawai.timbangan.show',
            compact('timbangan')
        );
    }


    /**
     * Form edit.
     */
    public function edit(ModelTimbangan $timbangan)
    {
        $timbangan->load([
            'antrian.sopir',
            'antrian.truk'
        ]);

        return view(
            'pegawai.timbangan.edit',
            compact('timbangan')
        );
    }


    /**
     * Update timbangan.
     */
    public function update(
        Request $request,
        ModelTimbangan $timbangan
    ) {

        $validated = $request->validate([

            'berat_masuk' => [
                'required',
                'numeric',
                'min:0',
            ],

            'berat_keluar' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'tanggal_timbang' => [
                'required',
                'date',
            ],

            'jam_timbang' => [
                'nullable',
                'date_format:H:i',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],

        ]);


        /*
        |--------------------------------------------------------------------------
        | Validasi berat
        |--------------------------------------------------------------------------
        */

        if (
            $request->filled('berat_keluar') &&
            (float) $request->berat_keluar >
            (float) $request->berat_masuk
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'berat_keluar' =>
                        'Berat keluar tidak boleh lebih besar dari berat masuk.'
                ]);

        }


        $beratMasuk =
            (float) $request->berat_masuk;

        $beratKeluar =
            $request->filled('berat_keluar')
                ? (float) $request->berat_keluar
                : null;

        $beratBersih =
            $beratKeluar !== null
                ? $beratMasuk - $beratKeluar
                : null;


        $timbangan->update([

            'berat_masuk' => $beratMasuk,

            'berat_keluar' => $beratKeluar,

            'berat_bersih' => $beratBersih,

            'tanggal_timbang' =>
                $validated['tanggal_timbang'],

            'jam_timbang' =>
                $validated['jam_timbang'] ?? $timbangan->jam_timbang,

            'keterangan' =>
                $validated['keterangan'] ?? null,

        ]);


        return redirect()
            ->route('pegawai.timbangan.index')
            ->with(
                'success',
                'Data timbangan berhasil diperbarui.'
            );
    }


    /**
     * Hapus timbangan.
     */
    public function destroy(ModelTimbangan $timbangan)
    {
        $timbangan->delete();

        return redirect()
            ->route('pegawai.timbangan.index')
            ->with(
                'success',
                'Data timbangan berhasil dihapus.'
            );
    }
}
