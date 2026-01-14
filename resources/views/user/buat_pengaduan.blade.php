<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan - Sistem Gawat Darurat Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar {
            background: linear-gradient(90deg, #0d6efd 0%, #0d6efd 100%);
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

        body {
            background-color: #f5f6fa;
        }

        .navbar-custom {
            background-color: #0d6efd;
            padding: 15px 0;
        }

        .navbar-custom h3 {
            color: white;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 15px;
        }

        .card-header {
            background-color: #0d6efd;
            color: white;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .btn-back {
            background: white;
            color: #0d6efd;
            font-weight: 500;
            border-radius: 8px;
            border: none;
            padding: 5px 10px;
        }

        .btn-back:hover {
            background: #e3e9ff;
        }

        #hapusBtn {
            display: none;
        }

        #file-name {
            width: auto !important;
            flex: 0 0 auto !important;
        }
    </style>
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

    <!-- Form Section -->
    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 1150px;">
            <div class="card-header">
                <h5 class="mb-0">Buat Pengaduan</h5>
                <a href="{{ url('/') }}" class="btn-back text-decoration-none">Kembali</a>
            </div>

            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('user.pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6 fw-bold">
                            <label for="nama_pelapor" class="form-label">Nama Pelapor</label>
                            <input type="text" name="nama_pelapor" id="nama_pelapor" class="form-control" required>
                        </div>
                        <div class="col-md-6 fw-bold">
                            <label for="jenis_kejadian" class="form-label">Jenis Kejadian</label>
                            <input type="text" name="jenis_kejadian" id="jenis_kejadian" class="form-control"
                                placeholder="Contoh: Kebakaran, Kecelakaan, dsb." required>
                        </div>
                    </div>

                    <div class="mb-3 fw-bold">
                        <label for="lokasi" class="form-label">Lokasi Kejadian</label>
                        <input type="text" name="lokasi" id="lokasi" class="form-control" required>
                    </div>

                    <div class="mb-3 fw-bold">
                        <label for="deskripsi" class="form-label">Deskripsi Kejadian</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control"
                            placeholder="Tuliskan kronologi kejadian"></textarea>
                    </div>

                    <div class="mb-3 fw-bold">
                        <label for="foto" class="form-label text-start d-block">Unggah Foto Bukti Kejadian</label>
                        <div class="input-group w-auto">
                            <label class="btn btn-primary mb-0">
                                <i class="fa-solid fa-upload me-1"></i> Pilih File
                                <input type="file" name="foto" id="foto" class="d-none" accept="image/*"
                                    onchange="previewFoto(event)">
                            </label>
                            <input type="text" id="file-name" class="form-control w-auto"
                                placeholder="Belum ada file dipilih" readonly>
                        </div>

                        <!-- Preview dan Tombol Hapus -->
                        <div class="mt-3 text-center">
                            <img id="preview" src="#" class="img-fluid rounded shadow-sm d-none" alt="Preview Foto"
                                width="180">
                            <br>
                            <button type="button" id="hapusBtn" class="btn btn-danger btn-sm mt-2"
                                onclick="hapusFoto()">
                                <i class="fa-solid fa-trash-can me-1"></i> Hapus Foto
                            </button>
                        </div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fa-solid fa-paper-plane me-1"></i> Kirim Pengaduan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script Preview & Hapus Foto -->
    <script>
        function previewFoto(event) {
            const input = event.target;
            const preview = document.getElementById('preview');
            const hapusBtn = document.getElementById('hapusBtn');
            const fileNameField = document.getElementById('file-name');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                fileNameField.value = file.name;

                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                    hapusBtn.style.display = 'inline-block';
                }
                reader.readAsDataURL(file);
            } else {
                fileNameField.value = "Belum ada file dipilih";
            }
        }

        function hapusFoto() {
            const input = document.getElementById('foto');
            const preview = document.getElementById('preview');
            const hapusBtn = document.getElementById('hapusBtn');
            const fileNameField = document.getElementById('file-name');

            input.value = '';
            fileNameField.value = 'Belum ada file dipilih';
            preview.src = '#';
            preview.classList.add('d-none');
            hapusBtn.style.display = 'none';
        }
    </script>
</body>

</html>