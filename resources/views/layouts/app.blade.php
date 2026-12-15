<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | RS Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8faf8;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.88), rgba(240, 253, 244, 0.90)),
                url("{{ asset('images/rs.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #14261c;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .navbar-admin {
            background: linear-gradient(90deg, #14532d 0%, #15803d 100%);
        }
        .navbar-admin .navbar-brand,
        .navbar-admin .nav-link {
            color: rgba(255, 255, 255, 0.94) !important;
            font-weight: 500;
            white-space: nowrap;
        }
        .navbar-admin .nav-link:hover,
        .navbar-admin .nav-link.active,
        .navbar-admin .dropdown-item.active {
            color: #ffffff !important;
            background: rgba(255, 255, 255, 0.16);
            border-radius: 8px;
        }
        .card {
            border: 1px solid #dcfce7;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 4px 18px rgba(20, 83, 45, 0.08);
        }
        .dashboard-hero-banner {
            background-image:
                linear-gradient(105deg, rgba(20, 83, 45, 0.90) 0%, rgba(21, 128, 61, 0.84) 100%),
                url("{{ asset('images/rs.jpeg') }}");
            background-size: cover;
            background-position: center;
            color: #ffffff;
            border-radius: 16px;
        }
        .btn-primary {
            background: #15803d;
            border-color: #15803d;
        }
        .btn-primary:hover {
            background: #166534;
            border-color: #166534;
        }
        .btn-outline-primary {
            color: #15803d;
            border-color: #15803d;
        }
        .btn-outline-primary:hover {
            background: #15803d;
            border-color: #15803d;
            color: #ffffff;
        }
        .table thead th {
            background: #f0fdf4;
            color: #14532d;
            font-weight: 600;
        }
        @media print {
            .no-print, nav, .btn, form.no-print {
                display: none !important;
            }
            body {
                background: #fff !important;
                background-image: none !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-admin sticky-top shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-nowrap" href="{{ route('dashboard') }}">
                <i class="bi bi-heart-pulse-fill"></i>
                <span>RS Sehat Sentosa</span>
            </a>
            <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#backendNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="backendNav">
                <ul class="navbar-nav me-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link px-2 {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}">Pasien</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('visits.*') ? 'active' : '' }}" href="{{ route('visits.index') }}">Kunjungan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('billings.*') ? 'active' : '' }}" href="{{ route('billings.index') }}">Administrasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('reports') ? 'active' : '' }}" href="{{ route('reports') }}">Laporan</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link px-2 dropdown-toggle {{ request()->routeIs('polis.*', 'doctors.*', 'schedules.*', 'users.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Data Master
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item {{ request()->routeIs('polis.*') ? 'active' : '' }}" href="{{ route('polis.index') }}">Poli</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('doctors.*') ? 'active' : '' }}" href="{{ route('doctors.index') }}">Dokter</a></li>
                                <li><a class="dropdown-item {{ request()->routeIs('schedules.*') ? 'active' : '' }}" href="{{ route('schedules.index') }}">Jadwal</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Pengguna</a></li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('my-visits') ? 'active' : '' }}" href="{{ route('my-visits') }}">Kunjungan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('my-visits.create') ? 'active' : '' }}" href="{{ route('my-visits.create') }}">Daftar Berobat</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">Pembayaran</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link px-2 {{ request()->routeIs('public.queue') ? 'active' : '' }}" href="{{ route('public.queue') }}">Antrean</a>
                        </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0 text-nowrap">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light">
                        <i class="bi bi-globe me-1"></i>Beranda
                    </a>
                    <span class="text-white small px-1 d-none d-xl-inline-flex align-items-center gap-1">
                        <span>{{ auth()->user()->name }}</span>
                        <span class="badge bg-light text-dark">{{ strtoupper(auth()->user()->role) }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button class="btn btn-sm btn-warning fw-semibold">Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show no-print">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show no-print">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger no-print">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>