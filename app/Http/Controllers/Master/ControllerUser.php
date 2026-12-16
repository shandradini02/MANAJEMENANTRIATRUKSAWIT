<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ControllerUser 
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");

            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.akun.index', compact('users'));
    }


    public function create()
    {
        return view('admin.akun.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'min:6',
                'confirmed'
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'pegawai'])
            ],

        ], [

            'name.required' => 'Nama wajib diisi.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',

            'role.required' => 'Role wajib dipilih.',

        ]);


        User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make(
                $validated['password']
            ),

            'role' => $validated['role'],

        ]);


        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }


    public function show(User $akun)
    {
        return view('admin.akun.show', [
            'user' => $akun
        ]);
    }


    public function edit(User $akun)
    {
        return view('admin.akun.edit', [
            'user' => $akun
        ]);
    }


    public function update(Request $request, User $akun)
    {
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255'
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($akun->id)
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'pegawai'])
            ],

        ], [

            'name.required' => 'Nama wajib diisi.',

            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',

            'role.required' => 'Role wajib dipilih.',

        ]);


        $akun->name = $validated['name'];

        $akun->email = $validated['email'];

        $akun->role = $validated['role'];


        if ($request->filled('password')) {

            $request->validate([

                'password' => [
                    'required',
                    'min:6',
                    'confirmed'
                ]

            ]);

            $akun->password = Hash::make(
                $request->password
            );
        }


        $akun->save();


        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }


    public function destroy(User $akun)
    {
        /*
        | Jangan menghapus akun yang sedang login
        */
        if ($akun->id === auth()->id()) {

            return back()
                ->with('error', 'Akun yang sedang digunakan tidak boleh dihapus.');
        }


        $akun->delete();


        return redirect()
            ->route('admin.akun.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}