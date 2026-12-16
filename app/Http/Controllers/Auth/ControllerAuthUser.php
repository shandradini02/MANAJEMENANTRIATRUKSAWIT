<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ControllerAuthUser 
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        /*
        |--------------------------------------------------------------------------
        | Jika sudah login
        |--------------------------------------------------------------------------
        */

        if (Auth::check()) {

            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'pegawai') {
                return redirect()->route('pegawai.dashboard');
            }

            Auth::logout();
        }

        return view('auth.loginuser');
    }


    /**
     * Proses login.
     */
    public function login(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
            ],
        ], [

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'password.required' =>
                'Password wajib diisi.',

            'password.min' =>
                'Password minimal 6 karakter.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | REMEMBER ME
        |--------------------------------------------------------------------------
        */

        $remember = $request->boolean('remember');


        /*
        |--------------------------------------------------------------------------
        | LOGIN
        |--------------------------------------------------------------------------
        */

        if (!Auth::attempt($credentials, $remember)) {

            return back()
                ->withErrors([
                    'email' =>
                        'Email atau password yang Anda masukkan salah.',
                ])
                ->withInput(
                    $request->only('email')
                );
        }


        /*
        |--------------------------------------------------------------------------
        | REGENERATE SESSION
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerate();


        /*
        |--------------------------------------------------------------------------
        | USER LOGIN
        |--------------------------------------------------------------------------
        */

        $user = Auth::user();


        if (!$user) {

            Auth::logout();

            return redirect()
                ->route('login')
                ->with(
                    'error',
                    'Akun tidak ditemukan.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | ADMIN
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {

            return redirect()
                ->route('admin.dashboard')
                ->with(
                    'success',
                    'Selamat datang, ' . $user->name . '!'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | PEGAWAI
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'pegawai') {

            return redirect()
                ->route('pegawai.dashboard')
                ->with(
                    'success',
                    'Selamat datang, ' . $user->name . '!'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | ROLE TIDAK VALID
        |--------------------------------------------------------------------------
        */

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                'error',
                'Role akun tidak dikenali. Silakan hubungi administrator.'
            );
    }
}