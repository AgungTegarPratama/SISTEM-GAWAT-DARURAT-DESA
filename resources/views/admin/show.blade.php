@extends('layouts.admin')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="container-fluid px-4">

    <!-- Judul Halaman -->
    <h3 class="fw-bold mb-1">Detail Pengaduan</h3>

    <!-- Card Utama -->
    <div class="card shadow-sm border-0" style="border-radius: 14px; max-width: 1000px;">

        <!-- Header Biru -->
        <div class="p-3 text-white fw-bold"
            style="background: linear-gradient(90deg, #0d6efd 0%, #007bff 100%);
                   border-top-left-radius: 14px; 
                   border-top-right-radius: 14px;">
            <i class="fa-solid fa-circle-info me-2"></i> Informasi Pengaduan
        </div>

        <!-- Tabel Informasi -->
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
                    <th class="bg-light">Tanggal Pengaduan</th>
                    <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
                </tr>

                <tr>
                    <th class="bg-light">Status</th>
                    <td>
                        @if ($pengaduan->status == 'Selesai')
                            <span class="badge bg-success px-3 py-2">Selesai</span>
                        @elseif ($pengaduan->status == 'Diproses')
                            <span class="badge bg-info text-dark px-3 py-2">Diproses</span>
                        @else
                            <span class="badge bg-warning text-dark px-3 py-2">Menunggu</span>
                        @endif
                    </td>
                </tr>

                <tr>
                    <th class="bg-light">Deskripsi Kejadian</th>
                    <td>{{ $pengaduan->deskripsi ?? '-' }}</td>
                </tr>

            </table>
        </div>

        <!-- Foto Bukti -->
        @if ($pengaduan->foto)
        <div class="text-center p-4">

            <div class="shadow-sm border rounded" 
                 style="width: 300px; margin:auto; overflow:hidden; border-radius: 10px;">
                <img src="{{ asset('storage/' . $pengaduan->foto) }}" 
                     class="img-fluid" alt="Foto Kejadian">
            </div>

            <p class="text-muted mt-2" style="font-size: 0.9rem;">
            </p>

            <a href="{{ asset('storage/' . $pengaduan->foto) }}" target="_blank"
               class="btn btn-sm btn-outline-primary rounded-pill px-3">
                Lihat ukuran penuh
            </a>

        </div>
        @endif

    </div>

    <!-- Tombol Kembali -->
    <div class="mt-3">
        <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary px-2">
            <i class="fa-solid"></i> Kembali
        </a>
    </div>

</div>
@endsection


@push('styles')
<style>
    .table th {
        font-weight: 600;
    }

    .btn-secondary {
        border-radius: 10px;
    }

    img.img-fluid:hover {
        transform: scale(1.03);
        transition: 0.3s ease-in-out;
    }
</style>
@endpush
