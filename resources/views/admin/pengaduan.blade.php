@extends('layouts.admin')

@section('title', 'Kelola Pengaduan')
@section('page_title', 'Kelola Pengaduan')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title mb-0">Daftar Pengaduan</h3>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Nama Pelapor</th>
                    <th>Jenis Kejadian</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduan as $item)
                    <tr>
                        <td>{{ $item->nama_pelapor }}</td>
                        <td>{{ $item->jenis_kejadian }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td>{{ $item->created_at->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge status-badge 
                                @if ($item->status == 'Selesai') bg-success
                                @elseif ($item->status == 'Diproses') bg-warning text-dark
                                @else bg-danger @endif"
                                data-id="{{ $item->id }}" style="cursor:pointer;">
                                {{ $item->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.pengaduan.show', $item->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                            <a href="{{ route('admin.pengaduan.edit', $item->id) }}" class="btn btn-warning btn-sm text-white">
                                <i class="fas fa-edit"></i> Edit Status
                            </a>

                            {{-- Hapus: pakai tombol type="button" + class delete-btn --}}
                            <form action="{{ route('admin.pengaduan.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm delete-btn">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <div class="pagination-container">
                {{ $pengaduan->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection


@push('scripts')
    {{-- SweetAlert2 CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    $(document).ready(function () {
        const table = $('.table');
        table.css({ opacity: 0, transform: 'translateY(10px)' });
        setTimeout(() => {
            table.css({ opacity: 1, transform: 'translateY(0)', transition: 'all 0.4s ease' });
        }, 100);

        // Smooth saat pagination
        $(document).on('click', '.pagination a', function () {
            $('html, body').animate({ scrollTop: $('.card').offset().top - 100 }, 300);
            table.css({ opacity: 0, transform: 'translateY(10px)' });
            setTimeout(() => { table.css({ opacity: 1, transform: 'translateY(0)' }); }, 400);
        });

        // Toggle status via AJAX (punyamu, hanya ganti alert error -> Swal)
        $('.status-badge').click(function () {
            const badge = $(this);
            const id = badge.data('id');

            $.ajax({
                url: `/admin/pengaduan/${id}/status`,
                type: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function (response) {
                    if (response.success) {
                        badge.text(response.new_status);
                        badge.removeClass('bg-success bg-warning bg-danger text-dark');

                        if (response.new_status === 'Selesai') {
                            badge.addClass('bg-success');
                        } else if (response.new_status === 'Diproses') {
                            badge.addClass('bg-warning text-dark');
                        } else {
                            badge.addClass('bg-danger');
                        }
                    }
                },
                error: function () {
                    Swal.fire('Gagal', 'Gagal memperbarui status.', 'error');
                }
            });
        });

        // Hapus data: SweetAlert2 + AJAX + toast sukses 1 detik
        $(document).on('click', '.delete-btn', function (e) {
            e.preventDefault();
            const form = $(this).closest('.delete-form');
            const url  = form.attr('action');
            const row  = form.closest('tr');

            Swal.fire({
                title: 'Yakin ingin menghapus data ini?',
                text: 'Data yang dihapus tidak bisa dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'OK',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        data: {
                            _method: 'DELETE',
                            _token: '{{ csrf_token() }}'
                        },
                        success: function () {
                            // animasi hilangkan baris
                            row.fadeOut(250, function(){ $(this).remove(); });

                            // notif sukses 1 detik
                            Swal.fire({
                                icon: 'success',
                                title: 'Data berhasil dihapus',
                                showConfirmButton: false,
                                timer: 3000
                            });
                        },
                        error: function () {
                            Swal.fire('Gagal', 'Terjadi kesalahan saat menghapus data.', 'error');
                        }
                    });
                }
            });
        });
    });
    </script>

    <style>
        .pagination { margin-bottom: 0; }
        .page-item.active .page-link { background-color: #007bff; border-color: #007bff; }
        .page-link { color: #007bff; border-radius: 6px; margin: 0 2px; }
        .page-link:hover { background-color: #0056b3; color: white; }
        .text-muted.small { font-size: 14px; color: #555 !important; }
        .pagination-container { display: flex; justify-content: flex-end; align-items: center; width: 100%; }
        .table { transition: all 0.4s ease; }
        .status-badge { cursor:pointer; }
    </style>
@endpush
