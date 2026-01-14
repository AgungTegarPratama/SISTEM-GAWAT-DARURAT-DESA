<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class UserController extends Controller
{
    /**
     * Tampilkan halaman buat pengaduan
     */
    public function index()
    {
        return view('user.buat_pengaduan');
    }

    /**
     * Simpan data pengaduan baru (dengan foto opsional)
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_pelapor' => 'required|string|max:255',
            'jenis_kejadian' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',

            'nama.required' => 'Nama pelapor wajib diisi.',
            'jenis.required' => 'Jenis kejadian wajib diisi.',
            'lokasi.required' => 'Lokasi kejadian wajib diisi.',
            'deskripsi.required' => 'Deskripsi kejadian wajib diisi.',
            'foto.required' => 'Foto bukti kejadian wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran gambar tidak boleh lebih dari 2MB.',
        ]);

        // Jika user mengunggah foto, simpan ke storage/public/pengaduan_foto
        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('pengaduan_foto', 'public');
            $validated['foto'] = $path;
        }

        // Tambahkan status default "Menunggu"
        $validated['status'] = 'Menunggu';

        // Simpan ke database
        Pengaduan::create($validated);

        // Redirect ke halaman sukses atau tampilkan pesan
        return redirect()->route('user.success')->with('success', 'Pengaduan berhasil dikirim!');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('user.detail_pengaduan', compact('pengaduan'));
    }

}
