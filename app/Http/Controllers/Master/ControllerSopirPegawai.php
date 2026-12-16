<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\ModelSopir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ControllerSopirPegawai 
{
    public function index(Request $request)
    {
        $query = ModelSopir::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sopirs = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pegawai.sopir.index', compact('sopirs'));
    }

    public function create()
    {
        return view('pegawai.sopir.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => 'required|string|max:255|unique:sopirs,nik',
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('foto/sopir', 'public');
        }

        ModelSopir::create($validated);

        return redirect()
            ->route('pegawai.sopir.index')
            ->with('success', 'Data sopir berhasil ditambahkan.');
    }

    public function show(ModelSopir $sopir)
    {
        $sopir->load([
            'truks',
            'antrians' => function ($query) {
                $query->latest()->limit(10);
            },
        ]);

        return view('pegawai.sopir.show', compact('sopir'));
    }

    public function edit(ModelSopir $sopir)
    {
        return view('pegawai.sopir.edit', compact('sopir'));
    }

    public function update(Request $request, ModelSopir $sopir)
    {
        $validated = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sopirs', 'nik')->ignore($sopir->id),
            ],
            'nama' => 'required|string|max:255',
            'no_hp' => 'nullable|string|max:255',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        if ($request->hasFile('foto')) {
            if ($sopir->foto) {
                Storage::disk('public')->delete($sopir->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('foto/sopir', 'public');
        }

        $sopir->update($validated);

        return redirect()
            ->route('pegawai.sopir.index')
            ->with('success', 'Data sopir berhasil diperbarui.');
    }

    public function destroy(ModelSopir $sopir)
    {
        if ($sopir->antrians()->exists()) {
            return redirect()
                ->route('pegawai.sopir.index')
                ->with(
                    'error',
                    'Sopir memiliki riwayat antrian dan tidak dapat dihapus.'
                );
        }

        if ($sopir->truks()->exists()) {
            return redirect()
                ->route('pegawai.sopir.index')
                ->with(
                    'error',
                    'Sopir masih terhubung dengan data truk.'
                );
        }

        if ($sopir->foto) {
            Storage::disk('public')->delete($sopir->foto);
        }

        $sopir->delete();

        return redirect()
            ->route('pegawai.sopir.index')
            ->with('success', 'Data sopir berhasil dihapus.');
    }
}