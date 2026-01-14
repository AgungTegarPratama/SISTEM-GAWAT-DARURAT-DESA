<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class LandingController extends Controller
{
    // 🏠 Halaman Utama
    public function index()
    {
        return view('user.landing');
    }

    // 📋 Halaman Daftar Pengaduan
    public function daftar()
    {
        // Ambil 5 data per halaman
        $pengaduan = \App\Models\Pengaduan::orderBy('created_at', 'desc')->paginate(5);

        return view('user.daftar_pengaduan', compact('pengaduan'));

    }


    // 📝 Halaman Buat Pengaduan
    public function buat()
    {
        return view('user.buat_pengaduan');
    }
}
