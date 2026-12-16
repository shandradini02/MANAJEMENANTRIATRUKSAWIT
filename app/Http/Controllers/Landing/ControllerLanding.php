<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;

class ControllerLanding 
{
    /**
     * Halaman utama
     */
    public function home()
    {
        return view('landing.home');
    }

    /**
     * Halaman tentang
     */
    public function tentang()
    {
        return view('landing.tentang');
    }

    /**
     * Halaman layanan
     */
    public function layanan()
    {
        return view('landing.layanan');
    }

    /**
     * Halaman kontak
     */
    public function kontak()
    {
        return view('landing.kontak');
    }
}