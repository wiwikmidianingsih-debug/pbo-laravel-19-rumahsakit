<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - RS Sehat Sentosa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-image:
                linear-gradient(135deg, rgba(20, 83, 45, 0.88) 0%, rgba(22, 163, 74, 0.80) 100%),
                url("{{ asset('images/rs.jpeg') }}");
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        h1, h2, h3, .btn {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .login-card {
            width: min(440px, 100%);
            border: 1px solid #dcfce7;
            border-radius: 20px;
        }
        .btn-teal {
            background: #15803d;
            border-color: #15803d;
            color: #fff;
            font-weight: 600;
        }
        .btn-teal:hover {
            background: #166534;
            border-color: #166534;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="card login-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2" style="width: 52px; height: 52px; background: #dcfce7; color: #15803d; font-size: 1.5rem;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <h3 class="fw-bold mb-1" style="color: #14532d">RS Sehat Sentosa</h3>
                <p class="text-muted small mb-0">Masuk ke Portal Pasien atau Sistem Pengelola</p>
            </div>

            @if(session('info'))
                <div class="alert alert-info small">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input class="form-control" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <input class="form-control" type="password" name="password" id="loginPassword" placeholder="Masukkan password Anda" required>
                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('loginPassword', this)" aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ingat sesi saya</label>
                </div>
                <button class="btn btn-teal w-100 py-2">Masuk</button>
            </form>

            <hr class="my-4">
            <div class="text-center">
                <p class="small text-muted mb-2">Pasien baru atau belum memiliki akun?</p>
                <a href="{{ route('register') }}" class="btn btn-outline-success w-100 fw-semibold">
                    <i class="bi bi-person-plus me-1"></i>Daftar Akun Pasien Baru
                </a>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="small text-secondary text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePass(id, btn) {
            const input = document.getElementById(id);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
