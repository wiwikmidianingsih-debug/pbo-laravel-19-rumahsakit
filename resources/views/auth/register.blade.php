<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Pasien - RS Sehat Sentosa</title>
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
            padding: 28px 16px;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        h1, h2, h3, .btn {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .register-card {
            width: min(700px, 100%);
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
    <div class="card register-card shadow-lg">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-2" style="width: 50px; height: 50px; background: #dcfce7; color: #15803d; font-size: 1.4rem;">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <h3 class="fw-bold mb-1" style="color: #14532d">Pendaftaran Akun Pasien</h3>
                <p class="text-muted small mb-0">Terbuka untuk umum. Buat akun mandiri untuk pendaftaran poliklinik online dan pantau antrean.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.process') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIK (Sesuai KTP / KIA)</label>
                        <input type="text" name="nik" value="{{ old('nik') }}" class="form-control" placeholder="16 digit NIK" required maxlength="20">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap Pasien</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Nama lengkap pasien" required maxlength="120">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="gender" class="form-select" required>
                            <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" max="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="08xxxxxxxxxx" required maxlength="20">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap</label>
                        <textarea name="address" rows="2" class="form-control" placeholder="Nama jalan, nomor rumah, kelurahan, kota" required>{{ old('address') }}</textarea>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Email Aktif (untuk Login)</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="contoh@email.com" required>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold mb-0">Password Pilihan Sendiri</label>
                            <button type="button" class="btn btn-link btn-sm p-0 text-success text-decoration-none" onclick="generateRandomPassword()">
                                <i class="bi bi-shuffle me-1"></i>Buat Acak
                            </button>
                        </div>
                        <div class="input-group">
                            <input type="password" name="password" id="regPassword" class="form-control" placeholder="Angka, huruf, atau simbol (min. 4)" required minlength="4">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass('regPassword', this)" aria-label="Tampilkan password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ulangi Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" id="regPasswordConfirm" class="form-control" placeholder="Ketik ulang password" required minlength="4">
                            <button class="btn btn-outline-secondary" type="button" onclick="togglePass('regPasswordConfirm', this)" aria-label="Tampilkan konfirmasi password">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-12">
                        <small class="text-muted">Anda bebas membuat password sendiri menggunakan angka (mis. <code>202612</code>), huruf, maupun kombinasi acak.</small>
                    </div>
                </div>

                <button class="btn btn-teal w-100 py-2 mt-4">Daftar &amp; Masuk Portal Pasien</button>
            </form>

            <div class="d-flex justify-content-between align-items-center mt-3 small">
                <a href="{{ route('home') }}" class="text-secondary text-decoration-none">
                    <i class="bi bi-arrow-left me-1"></i>Beranda
                </a>
                <span>
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #15803d">Masuk di sini</a>
                </span>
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

        function generateRandomPassword() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
            let pass = '';
            for (let i = 0; i < 8; i++) {
                pass += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            const p1 = document.getElementById('regPassword');
            const p2 = document.getElementById('regPasswordConfirm');
            p1.value = pass;
            p2.value = pass;
            p1.type = 'text';
            p2.type = 'text';
        }
    </script>
</body>
</html>
