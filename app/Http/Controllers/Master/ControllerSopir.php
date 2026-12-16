<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelSopir;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ControllerSopir
{
    /**
     * Menampilkan daftar sopir.
     */
    public function index(Request $request)
    {
        $query = ModelSopir::query();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', '%' . $search . '%')
                    ->orWhere('nama', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%');
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sopirs = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.sopir.index', compact('sopirs'));
    }

    /**
     * Form tambah sopir.
     */
    public function create()
    {
        return view('admin.sopir.create');
    }

    /**
     * Simpan sopir baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:255',
                'unique:sopirs,nik',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ]);

        // Upload foto jika ada
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('foto/sopir', 'public');
        }

        ModelSopir::create($validated);

        return redirect()
            ->route('admin.sopir.index')
            ->with('success', 'Data sopir berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail sopir.
     */
    public function show(ModelSopir $sopir)
    {
        $sopir->load([
            'truks',
            'antrians' => function ($query) {
                $query->latest()->limit(10);
            },
        ]);

        return view('admin.sopir.show', compact('sopir'));
    }

    /**
     * Form edit sopir.
     */
    public function edit(ModelSopir $sopir)
    {
        return view('admin.sopir.edit', compact('sopir'));
    }

    /**
     * Update data sopir.
     */
    public function update(Request $request, ModelSopir $sopir)
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sopirs', 'nik')->ignore($sopir->id),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'no_hp' => [
                'nullable',
                'string',
                'max:255',
            ],

            'alamat' => [
                'nullable',
                'string',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('foto/sopir', 'public');
        }

        $sopir->update($validated);

        return redirect()
            ->route('admin.sopir.index')
            ->with('success', 'Data sopir berhasil diperbarui.');
    }

    /**
     * Hapus sopir.
     */
    public function destroy(ModelSopir $sopir)
    {
        /*
         * Jangan hapus sopir yang masih memiliki
         * riwayat transaksi/antrian.
         */
        if ($sopir->antrians()->exists()) {
            return redirect()
                ->route('admin.sopir.index')
                ->with('error',
                    'Sopir tidak dapat dihapus karena sudah memiliki riwayat antrian. Silakan ubah status menjadi nonaktif.'
                );
        }

        if ($sopir->truks()->exists()) {
            return redirect()
                ->route('admin.sopir.index')
                ->with('error',
                    'Sopir tidak dapat dihapus karena masih terhubung dengan data truk.'
                );
        }

        $sopir->delete();

        return redirect()
            ->route('admin.sopir.index')
            ->with('success', 'Data sopir berhasil dihapus.');
    }
}
