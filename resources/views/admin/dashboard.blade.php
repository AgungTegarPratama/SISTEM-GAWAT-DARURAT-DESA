@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Selamat Datang, Admin!')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <h6 class="fw-bold text-dark">Senang melihatmu kembali di dashboard hari ini.</h4>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-lg border-0 text-white"
                style="background: linear-gradient(135deg, #007bff, #007bff); border-radius: 15px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h1 class="fw-bold">{{ $total_pengaduan }}</h1>
                        <p class="mb-1">Total Pengaduan</p>
                        <a href="{{ route('admin.pengaduan.index') }}" class="text-white fw-semibold">
                            Lihat Detail <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <div class="text-end">
                        <i class="fas  fa-info-circle fa-3x text-white-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
