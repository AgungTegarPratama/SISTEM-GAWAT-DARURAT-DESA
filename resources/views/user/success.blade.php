@extends('layouts.user')

@section('title', 'Pengaduan Berhasil Dikirim')

@section('content')
<div class="container d-flex flex-column justify-content-center align-items-center vh-100 text-center">
    <div class="card shadow-lg border-0 p-5" style="max-width: 600px; border-radius: 20px;">
        <div class="mb-4">
            <i class="fas fa-check-circle text-success" style="font-size: 70px;"></i>
        </div>

        <h2 class="fw-bold text-success mb-3">Pengaduan Anda Berhasil Dikirim!</h2>
        <p class="text-muted mb-4">Terima kasih telah melaporkan kejadian. Tim kami akan segera menindaklanjuti laporan Anda.</p>

        <a href="{{ route('user.buat_pengaduan') }}" class="btn btn-primary px-4 py-2 rounded-pill fw-semibold shadow-sm">
            <i class="fas fa-plus-circle me-2"></i> Buat Pengaduan Lainnya
        </a>
    </div>
</div>

{{-- Tambahkan style agar tampil elegan --}}
<style>
    body {
        background: linear-gradient(135deg, #ffffffff, #f1f8e9);
    }

    .card {
        animation: popIn 0.4s ease-in-out;
    }

    @keyframes popIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .btn-primary {
        background-color: #007bff;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #0056b3;
        transform: scale(1.05);
    }
</style>
@endsection
