<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | RS Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --navy: #14532d;
            --teal: #15803d;
            --teal-dark: #166534;
            --pale: #f0fdf4;
            --surface: #f7fbf8;
            --muted: #4b6355;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #14261c;
            background: #ffffff;
        }
        h1, h2, h3, h4, h5, h6, .navbar-brand, .btn {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .navbar-public {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #dcfce7;
            box-shadow: 0 2px 18px rgba(20, 83, 45, 0.07);
        }
        .brand-mark {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: #fff;
            border-radius: 12px;
            font-size: 1.15rem;
        }
        .nav-link {
            font-weight: 600;
            color: #1e3a29 !important;
            padding: 0.5rem 0.85rem !important;
            border-radius: 8px;
        }
        .nav-link:hover,
        .nav-link.active {
            color: var(--teal) !important;
            background: #f0fdf4;
        }
        .btn-main {
            background: var(--teal);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-main:hover {
            background: var(--teal-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .btn-outline-navy {
            border: 1.5px solid var(--teal);
            color: var(--teal);
            background: #ffffff;
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 600;
        }
        .btn-outline-navy:hover {
            background: var(--teal);
            color: #fff;
        }
        .hero {
            background-image:
                linear-gradient(120deg, rgba(255, 255, 255, 0.93) 0%, rgba(240, 253, 244, 0.88) 55%, rgba(220, 252, 231, 0.78) 100%),
                url("{{ asset('images/rs.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            padding: 72px 0;
            border-bottom: 1px solid #dcfce7;
        }
        .hero h1 {
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.03em;
        }
        .hospital-photo-frame {
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #dcfce7;
            box-shadow: 0 10px 26px rgba(20, 83, 45, 0.12);
        }
        .hospital-photo-frame img {
            width: 100%;
            height: 175px;
            object-fit: cover;
            display: block;
        }
        .eyebrow {
            color: var(--teal);
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.78rem;
        }
        .section {
            padding: 64px 0;
        }
        .soft-bg {
            background: var(--surface);
        }
        .mint-bg {
            background: var(--pale);
        }
        .card-clean {
            border: 1px solid #dcfce7;
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(20, 83, 45, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card-clean:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(20, 83, 45, 0.11);
        }
        .iconbox {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #dcfce7;
            color: var(--teal);
            font-size: 1.35rem;
            flex-shrink: 0;
        }
        .doctor-avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #dcfce7;
            color: var(--navy);
            font-size: 1.5rem;
        }
        .page-head {
            background-image:
                linear-gradient(120deg, rgba(255, 255, 255, 0.93) 0%, rgba(240, 253, 244, 0.88) 100%),
                url("{{ asset('images/rs.jpeg') }}");
            background-size: cover;
            background-position: center;
            padding: 48px 0;
            border-bottom: 1px solid #dcfce7;
        }
        footer {
            background: linear-gradient(135deg, #14532d 0%, #166534 100%);
            color: #dcfce7;
            padding: 48px 0 28px;
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-public sticky-top py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-mark"><i class="bi bi-heart-pulse-fill"></i></span>
                <span style="color: var(--navy)">RS Sehat <span style="color: var(--teal)">Sentosa</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNav">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-1 my-2 my-lg-0">
                   <li class="nav-item">
   <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('public.polis') ? 'active' : '' }}" href="{{ route('public.polis') }}">Poliklinik</a>
</li>
<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('public.doctors') ? 'active' : '' }}" href="{{ route('public.doctors') }}">Dokter & Jadwal</a>
</li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle {{ request()->routeIs('public.queue', 'public.profile', 'public.contact') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown" aria-expanded="false">
        Lainnya
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item {{ request()->routeIs('public.queue') ? 'active' : '' }}" href="{{ route('public.queue') }}">Antrean</a></li>
        <li><a class="dropdown-item {{ request()->routeIs('public.profile') ? 'active' : '' }}" href="{{ route('public.profile') }}">Profil</a></li>
        <li><a class="dropdown-item {{ request()->routeIs('public.contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">Kontak</a></li>
    </ul>
</li>
</li>
                </ul>
               <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0 text-nowrap">
    @auth
        <a class="btn btn-sm btn-outline-navy" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
    @else
        <a class="nav-link px-2" href="{{ route('login') }}">Masuk</a>
        <a class="btn btn-sm btn-outline-navy" href="{{ route('register') }}">Daftar</a>
    @endauth
</div>
                </div>
            </div>
        </div>
    </nav>

    @if(session('info'))
        <div class="container mt-3">
            <div class="alert alert-info alert-dismissible fade show">
                {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <h5 class="text-white fw-bold mb-2">
                        <i class="bi bi-heart-pulse-fill text-white me-2"></i>RS Sehat Sentosa
                    </h5>
                    <p class="mb-3 text-white-50">
                        Sistem Informasi Rumah Sakit terpadu untuk informasi layanan poliklinik, katalog dokter,
                        jadwal praktik, pemantauan antrean real-time, serta pendaftaran kunjungan online.
                    </p>
                    <span class="badge bg-white text-success px-3 py-2 fw-semibold">
                        <i class="bi bi-clock-fill me-1"></i>Layanan IGD Siaga 24 Jam
                    </span>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Navigasi Layanan</h6>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        <li><a class="text-white-50" href="{{ route('public.polis') }}">Poliklinik</a></li>
                        <li><a class="text-white-50" href="{{ route('public.doctors') }}">Direktori Dokter</a></li>
                        <li><a class="text-white-50" href="{{ route('public.schedules') }}">Jadwal Praktik</a></li>
                        <li><a class="text-white-50" href="{{ route('public.queue') }}">Monitor Antrean</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-bold mb-3">Kontak Rumah Sakit</h6>
                    <p class="mb-2"><i class="bi bi-geo-alt me-2 text-white"></i>Jl. Kesehatan No. 10, Bandar Lampung</p>
                    <p class="mb-2"><i class="bi bi-telephone me-2 text-white"></i>(0721) 123-456 / IGD: 119</p>
                    <p class="mb-0"><i class="bi bi-envelope me-2 text-white"></i>info@sehatsentosa.test</p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-white-50 gap-2">
                <span>&copy; {{ date('Y') }} RS Sehat Sentosa. Melayani dengan sepenuh hati, aman, dan terpercaya.</span>
                <span>Layanan Rawat Jalan &amp; Pendaftaran Online</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
