<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Pengaduan - SIGADES</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
    }

    .navbar {
      background: linear-gradient(90deg, #0d6efd 0%, #0b5ed7 100%);
    }

    .navbar .navbar-brand {
      color: #fff;
    }

    .navbar .nav-link {
      color: #fff !important;
      font-weight: 600;
      opacity: .9;
      position: relative;
      transition: opacity .15s ease, transform .15s ease;
    }

    .navbar .nav-link:hover {
      opacity: 1;
      transform: translateY(-1px);
    }

    .btn-back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background-color: #0d6efd;
      color: white;
      border: none;
      border-radius: 8px;
      padding: 8px 16px;
      font-weight: 500;
      transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .btn-back:hover {
      background-color: #0b5ed7;
      color: #fff;
      transform: translateY(-2px);
      text-decoration: none;
    }

    .btn-back i {
      font-size: 1rem;
    }

    .pagination {
      margin-bottom: 0;
    }

    .pagination .page-link {
      border-radius: 8px;
      padding: 6px 12px;
    }
  </style>
  <script src="https://kit.fontawesome.com/a2d9d6dd4a.js" crossorigin="anonymous"></script>
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="{{ route('landing') }}">SIGADES</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('daftar.pengaduan') ? 'active' : '' }}"
              href="{{ route('daftar.pengaduan') }}">Daftar Pengaduan</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('buat.pengaduan') ? 'active' : '' }}"
              href="{{ route('buat.pengaduan') }}">Buat Pengaduan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4 fw-bold">Daftar Pengaduan</h2>

      <table class="table table-bordered table-striped align-middle shadow-sm">
        <thead class="table-primary text-center">
          <tr>
            <th>Nama Pelapor</th>
            <th>Jenis Kejadian</th>
            <th>Lokasi</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pengaduan as $item)
            <tr>
              <td>{{ $item->nama_pelapor }}</td>
              <td>{{ $item->jenis_kejadian }}</td>
              <td>{{ $item->lokasi }}</td>
              <td>{{ $item->created_at->format('d M Y') }}</td>
              <td class="text-center">
                <span class="badge bg-{{ $item->status == 'Selesai' ? 'success' : 'warning' }}">
                  {{ $item->status }}
                </span>
              </td>
              <td class="text-center align-middle">
                <a href="{{ route('user.pengaduan.detail', $item->id) }}"
                  class="btn btn-primary btn-sm px-3 py-1">
                  <i class="fa-solid fa-eye me-1"></i> Detail
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="d-flex justify-content-end mt-4">
        {{ $pengaduan->links('pagination::bootstrap-5') }}
      </div>

      <div class="mt-4">
        <a href="{{ url('/') }}" class="btn-back text-decoration-none"></i>Kembali</a>
      </div>
    </div>
  </section>
</body>

</html>