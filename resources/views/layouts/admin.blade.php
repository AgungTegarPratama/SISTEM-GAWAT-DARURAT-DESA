<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>

    {{-- AdminLTE CSS --}}
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">

    <style>
        /* ======== 🎨 CUSTOM WARNA SESUAI SGDD ======== */
        .main-sidebar {
            background-color: #007bff !important; /* Warna utama sidebar */
        }

        .brand-link {
            background-color: #0069d9 !important;
            color: #fff !important;
            border-bottom: none !important;
        }

        .brand-link .brand-text {
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .nav-sidebar .nav-item > .nav-link {
            color: #f8f9fa !important; /* Teks putih */
            border-radius: 8px;
            margin: 2px 6px;
            transition: all 0.2s ease;
        }

        .nav-sidebar .nav-item > .nav-link.active {
            background-color: #0056b3 !important; /* Biru tua */
            color: #ffffff !important;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        .nav-sidebar .nav-item > .nav-link:hover {
            background-color: #339dff !important;
            color: #ffffff !important;
        }

        .nav-icon {
            color: #ffffffcc !important;
        }

        .nav-link.active .nav-icon,
        .nav-link:hover .nav-icon {
            color: #ffffff !important;
        }

        /* Navbar atas */
        .navbar-white {
            background-color: #ffffff !important;
            border-bottom: 2px solid #050505ff;
        }

        .navbar-light .nav-link {
            color: #111112ff !important;
            font-weight: 500;
        }

        .navbar-light .nav-link:hover {
            color: #0f0f10ff !important;
        }

        /* Tombol logout hover */
        .logout-hover:hover {
            background-color: #f8d7da !important;
            color: #c82333 !important;
        }

        /* Footer */
        .main-footer {
            background-color: #f8f9fa;
            border-top: 2px solid #0a0b0bff;
            color: #555;
        }

        /* Dropdown animasi */
        .dropdown-menu {
            transform: translateY(10px);
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease-in-out;
        }

        .show > .dropdown-menu {
            transform: translateY(0);
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

        {{-- Navbar --}}
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            {{-- Navbar Right Menu --}}
            <ul class="navbar-nav ml-auto align-items-center">
                @auth('admin')
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="adminDropdown"
                            role="button" data-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle text-primary mr-2 fa-lg"></i>
                            <span class="fw-semibold text-dark">Admin</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow border-0 rounded-3 p-2"
                            aria-labelledby="adminDropdown" style="min-width: 120px;">
                            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item text-center text-danger fw-semibold logout-hover rounded py-2">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </nav>

        {{-- Sidebar --}}
        <aside class="main-sidebar elevation-4">
            <a href="{{ route('admin.dashboard') }}" class="brand-link text-center">
                <span class="brand-text font-weight-light">SIGADES</span>
            </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}"
                                class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.pengaduan.index') }}"
                                class="nav-link {{ request()->is('admin/pengaduan*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-clipboard-list"></i>
                                <p>Kelola Pengaduan</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        {{-- Content Wrapper --}}
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <h1>@yield('page_title')</h1>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>

        {{-- Footer --}}
        <footer class="main-footer text-center">
            <strong>&copy; {{ date('Y') }} Sistem Gawat Darurat Desa</strong>
        </footer>
    </div>

    {{-- JS --}}
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('vendor/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    @stack('scripts')
</body>

</html>
