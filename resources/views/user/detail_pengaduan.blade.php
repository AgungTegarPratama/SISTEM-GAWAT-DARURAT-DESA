@extends('layouts.user')

@section('content')
<div class="container py-4">

    <!-- Judul Halaman -->
    <h3 class="fw-bold mb-1">Detail Pengaduan</h3>

    <div class="card shadow-sm border-0 mx-auto" style="max-width: 1200px;">
        
        <!-- Header Card Biru -->
        <div class="p-3 text-white fw-bold"
             style="background: linear-gradient(90deg, #0d6efd 0%, #007bff 100%); border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <i class="fa-solid fa-circle-info me-2"></i> Informasi Pengaduan
        </div>

        <!-- Isi Card -->
        <div class="table-responsive">
            <table class="table table-bordered mb-0">

                <tr>
                    <th class="bg-light" style="width: 30%;">Nama Pelapor</th>
                    <td>{{ $pengaduan->nama_pelapor }}</td>
                </tr>

                <tr>
                    <th class="bg-light">Jenis Kejadian</th>
                    <td>{{ $pengaduan->jenis_kejadian }}</td>
                </tr>

                <tr>
                    <th class="bg-light">Lokasi Kejadian</th>
                    <td>{{ $pengaduan->lokasi }}</td>
                </tr>

                <tr>
                    <th class="bg-light">Tanggal</th>
                    <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
                </tr>

                <tr>
                    <th class="bg-light">Status</th>
                    <td>
                        @if($pengaduan->status == 'Menunggu')
                            <span class="badge bg-warning text-dark px-3 py-2">Menunggu</span>
                        @elseif($pengaduan->status == 'Diproses')
                            <span class="badge bg-info text-dark px-3 py-2">Diproses</span>
                        @else
                            <span class="badge bg-success px-3 py-2">Selesai</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th class="bg-light">Deskripsi Kejadian</th>
                    <td>{{ $pengaduan->deskripsi }}</td>
                </tr>

            </table>
        </div>

        <!-- Foto Bukti -->
        @if($pengaduan->foto)
        <div class="text-center p-4">
            <div class="shadow-sm border rounded" style="width: 350px; margin:auto; overflow:hidden;">
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" class="img-fluid" alt="Foto Bukti">
            </div>
            <p class="text-muted mt-2">Foto Bukti Kejadian</p>
        </div>
        @endif

    </div>

    <!-- Tombol Kembali -->
    <div class="mt-3">
        <a href="{{ route('daftar.pengaduan') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

</div>
@endsection
