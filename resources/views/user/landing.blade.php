<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistem Gawat Darurat Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Ikon -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{
      --primary:#0d6efd;
      --primary-dark:#0a58ca;
      --ink:#0f172a;
      --muted:#64748b;
      --soft:#f6f9ff;
    }

    /* NAVBAR */
    .navbar{
      background: linear-gradient(90deg, var(--primary) 0%, #0d6efd 100%);
    }
    .navbar .nav-link{
      font-weight:600; opacity:.9; transition:opacity .15s ease, transform .15s ease;
    }
    .navbar .nav-link:hover{ opacity:1; transform:translateY(-1px); }

    /* HERO */
    .hero{
      background:
        radial-gradient(1000px 500px at 10% -10%, rgba(255,255,255,.25), transparent 60%),
        radial-gradient(1000px 500px at 90% 0%, rgba(255,255,255,.15), transparent 60%),
        linear-gradient(180deg, #0d6efd 0%, #0d6efd 60%, #0d6efd 100%);
      color:#fff;
    }
    .hero .display-4{
      font-weight:800; letter-spacing:.2px;
      text-shadow:0 10px 30px rgba(0,0,0,.15);
    }
    .btn-cta{
      padding:.9rem 1.25rem; font-weight:700; border-radius:.9rem;
      box-shadow:0 12px 24px rgba(255,255,255,.18);
      transition:transform .15s ease, box-shadow .2s ease, background .2s ease;
    }
    .btn-cta:hover{ transform:translateY(-1px); box-shadow:0 14px 30px rgba(255,255,255,.24); }

    /* SECTION GENERIC */
    section h2.section-title{
      font-weight:800; letter-spacing:.3px;
    }
    .lead-muted{ color:var(--muted); }

    /* FOOTER */
    .site-footer{
      background:#0b1220; color:#cbd5e1;
    }
    .site-footer a{ color:#e2e8f0; text-decoration:none; }
    .site-footer a:hover{ color:#fff; }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="{{ route('landing') }}">SIGADES</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('daftar.pengaduan') }}">Daftar Pengaduan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="{{ route('buat.pengaduan') }}">Buat Pengaduan</a>
        </li>
        <li class="nav-item ms-2">
          <a href="{{ route('admin.login') }}" class="nav-link text-white">
            <i class="bi bi-shield-lock-fill me-1"></i> Login Admin
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero text-white text-center py-5" style="margin-top:56px;">
  <div class="container py-4">
    <h1 class="display-4 fw-bold">Sistem Gawat Darurat Desa</h1>
    <p class="lead">Layanan tanggap darurat cepat dan terpadu di lingkungan desa Anda.</p>
    <a href="{{ route('buat.pengaduan') }}" class="btn btn-light btn-cta mt-2">Laporkan Kejadian Sekarang</a>
</section>

<!-- TENTANG -->
<section class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-3">Tentang Sistem Gawat Darurat Desa</h2>
    <p class="text-center fs-5 lead-muted mx-auto" style="max-width: 860px;">
      Sistem Gawat Darurat Desa (SIGADES) adalah platform digital yang dirancang untuk membantu warga desa
      melaporkan kejadian darurat seperti kebakaran, kecelakaan, bencana alam, atau keadaan medis mendesak.
    </p>
  </div>
</section>

<footer class="site-footer text-center py-4 mt-5">
  <div class="container">
    <p class="mb-1">&copy; {{ date('Y') }} Sistem Gawat Darurat Desa</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
