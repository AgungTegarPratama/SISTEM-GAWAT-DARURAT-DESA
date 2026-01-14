@extends('layouts.main')

@section('title', 'Dashboard User - Sistem Gawat Darurat Desa')

@section('content')

{{-- ✅ Letakkan TOAST DI SINI, paling atas dalam section content --}}
@if (session('success'))
    <div class="position-fixed top-50 start-50 translate-middle p-3" style="z-index: 9999;">
        <div id="toastSuccess" class="toast align-items-center text-bg-success border-0 shadow-lg fade show"
             role="alert" aria-live="assertive" aria-atomic="true"
             style="min-width: 300px; border-radius: 12px; backdrop-filter: blur(8px);">
            <div class="d-flex">
                <div class="toast-body fw-semibold">
                    ✅ {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toastEl = document.getElementById('toastSuccess');
            const toast = new bootstrap.Toast(toastEl, { delay: 3000 });
            toast.show();
        });
    </script>
@endif

{{-- ✅ Setelah toast, baru mulai container utama --}}
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4>Buat Pengaduan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.pengaduan.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nama_pelapor">Nama Pelapor</label>
                            <input type="text" name="nama_pelapor" id="nama_pelapor" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="jenis_kejadian">Jenis Kejadian</label>
                            <input type="text" name="jenis_kejadian" id="jenis_kejadian" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="lokasi">Lokasi Kejadian</label>
                            <input type="text" name="lokasi" id="lokasi" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="deskripsi">Deskripsi Kejadian</label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control"
                                placeholder="Tuliskan kronologi kejadian (opsional)"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-45">Kirim Pengaduan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
