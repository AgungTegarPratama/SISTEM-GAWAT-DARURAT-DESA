<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AdminController extends Controller
{
    // DASHBOARD
    public function index()
    {
        // Hitung total pengaduan
        $total_pengaduan = Pengaduan::count();

        // Kirim ke view dashboard
        return view('admin.dashboard', compact('total_pengaduan'));
    }

    // DETAIL
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.show', compact('pengaduan'));
    }

    // FORM EDIT STATUS
    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.edit', compact('pengaduan'));
    }

    // SIMPAN PERUBAHAN STATUS
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:50',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;
        $pengaduan->save();

        return redirect()->route('admin.pengaduan.index')->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    // HAPUS
    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->delete();

        return redirect()->route('admin.pengaduan.index')->with('success', 'Data pengaduan berhasil dihapus.');
    }

    // UPDATE STATUS OTOMATIS
    public function updateStatus($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $statusOrder = ['Menunggu', 'Diproses', 'Selesai'];
        $currentIndex = array_search($pengaduan->status, $statusOrder);
        $nextStatus = $statusOrder[($currentIndex + 1) % count($statusOrder)];

        $pengaduan->status = $nextStatus;
        $pengaduan->save();

        return response()->json([
            'success' => true,
            'new_status' => $nextStatus,
        ]);
    }

    // DAFTAR PENGADUAN (halaman kelola pengaduan)
    public function pengaduanIndex()
    {
            $pengaduan = \App\Models\Pengaduan::latest()->paginate(5);
    return view('admin.pengaduan', compact('pengaduan'));
    }
}
