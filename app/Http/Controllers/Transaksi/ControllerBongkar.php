<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ModelBongkar;
use App\Models\ModelAntrian;
use App\Models\ModelLokasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerBongkar
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = ModelBongkar::with([
            'antrian.sopir',
            'antrian.truk',
            'antrian.lokasi',
            'lokasi',
            'petugas',
        ]);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'status',
                    'like',
                    '%' . $search . '%'
                );

                $q->orWhereHas(
                    'antrian',
                    function ($q) use ($search) {

                        $q->where(
                            'nomor_antrian',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );

                $q->orWhereHas(
                    'antrian.sopir',
                    function ($q) use ($search) {

                        $q->where(
                            'nama',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );

                $q->orWhereHas(
                    'antrian.truk',
                    function ($q) use ($search) {

                        $q->where(
                            'nomor_polisi',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );

                $q->orWhereHas(
                    'lokasi',
                    function ($q) use ($search) {

                        $q->where(
                            'nama_lokasi',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        if ($request->filled('status')) {

            $query->where(
                'status',
                $request->status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($request->filled('tanggal')) {

            $query->whereDate(
                'tanggal_bongkar',
                $request->tanggal
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $bongkars = $query
            ->latest('tanggal_bongkar')
            ->latest('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view(
            'pegawai.bongkar.index',
            compact('bongkars')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        /*
        | Ambil antrian yang belum mempunyai bongkar
        | dan statusnya sudah bongkar.
        */

        $antrians = ModelAntrian::with([
            'sopir',
            'truk',
            'lokasi',
        ])
            ->whereIn('status', [
                'bongkar',
                'ditimbang'
            ])
            ->whereDoesntHave('bongkar')
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam_masuk', 'desc')
            ->get();

        $lokasis = ModelLokasi::where(
            'status',
            'aktif'
        )
            ->orderBy('nama_lokasi')
            ->get();

        return view(
            'pegawai.bongkar.create',
            compact(
                'antrians',
                'lokasis'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'antrian_id' => [
                'required',
                'exists:antrians,id',
                'unique:bongkars,antrian_id',
            ],

            'lokasi_id' => [
                'nullable',
                'exists:lokasis,id',
            ],

            'tanggal_bongkar' => [
                'required',
                'date',
            ],

            'jam_mulai' => [
                'nullable',
                'date_format:H:i',
            ],

            'jam_selesai' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:jam_mulai',
            ],

            'status' => [
                'required',
                'in:menunggu,proses,selesai',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | PETUGAS LOGIN
        |--------------------------------------------------------------------------
        */

        $validated['petugas_id'] = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | SIMPAN
        |--------------------------------------------------------------------------
        */

        $bongkar = ModelBongkar::create(
            $validated
        );

        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS ANTRIAN
        |--------------------------------------------------------------------------
        */

        $antrian = ModelAntrian::find(
            $validated['antrian_id']
        );

        if ($antrian) {

            if ($validated['status'] === 'selesai') {

                $antrian->update([
                    'status' => 'selesai'
                ]);

            } else {

                $antrian->update([
                    'status' => 'bongkar'
                ]);
            }
        }

        return redirect()
            ->route('pegawai.bongkar.index')
            ->with(
                'success',
                'Data bongkar berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(ModelBongkar $bongkar)
    {
        $bongkar->load([
            'antrian.sopir',
            'antrian.truk',
            'antrian.lokasi',
            'lokasi',
            'petugas',
        ]);

        return view(
            'pegawai.bongkar.show',
            compact('bongkar')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(ModelBongkar $bongkar)
    {
        $bongkar->load([
            'antrian.sopir',
            'antrian.truk',
            'antrian.lokasi',
            'lokasi',
        ]);

        $lokasis = ModelLokasi::where(
            'status',
            'aktif'
        )
            ->orderBy('nama_lokasi')
            ->get();

        return view(
            'pegawai.bongkar.edit',
            compact(
                'bongkar',
                'lokasis'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        ModelBongkar $bongkar
    ) {
        $validated = $request->validate([

            'lokasi_id' => [
                'nullable',
                'exists:lokasis,id',
            ],

            'tanggal_bongkar' => [
                'required',
                'date',
            ],

            'jam_mulai' => [
                'nullable',
                'date_format:H:i',
            ],

            'jam_selesai' => [
                'nullable',
                'date_format:H:i',
                'after_or_equal:jam_mulai',
            ],

            'status' => [
                'required',
                'in:menunggu,proses,selesai',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $bongkar->update(
            $validated
        );

        /*
        |--------------------------------------------------------------------------
        | UPDATE STATUS ANTRIAN
        |--------------------------------------------------------------------------
        */

        $antrian = $bongkar->antrian;

        if ($antrian) {

            if ($validated['status'] === 'selesai') {

                $antrian->update([
                    'status' => 'selesai'
                ]);

            } else {

                $antrian->update([
                    'status' => 'bongkar'
                ]);
            }
        }

        return redirect()
            ->route('pegawai.bongkar.index')
            ->with(
                'success',
                'Data bongkar berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy(ModelBongkar $bongkar)
    {
        $antrian = $bongkar->antrian;

        /*
        | Hapus data bongkar
        */

        $bongkar->delete();

        /*
        | Kembalikan status antrian
        */

        if ($antrian) {

            $antrian->update([
                'status' => 'bongkar'
            ]);
        }

        return redirect()
            ->route('pegawai.bongkar.index')
            ->with(
                'success',
                'Data bongkar berhasil dihapus.'
            );
    }
}
