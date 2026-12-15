@extends('frontend.layout')

@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="eyebrow mb-2">Sistem Informasi Rumah Sakit Terpadu</div>
                <h1 class="display-5 mb-3">
                    Pelayanan Medis Profesional, <span style="color: var(--teal)">Cepat, &amp; Terstruktur.</span>
                </h1>
                <p class="lead text-secondary mb-4">
                    Akses informasi poliklinik, cari dokter spesialis, periksa jadwal praktik beserta sisa kuota,
                    pantau nomor antrean hari ini, hingga daftar kunjungan berobat secara online.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-main btn-lg" href="{{ route('public.register') }}">
                        Daftar Kunjungan Online <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a class="btn btn-outline-navy btn-lg" href="{{ route('public.queue') }}">
                        <i class="bi bi-display me-1"></i>Pantau Antrean Hari Ini
                    </a>
                </div>
                <div class="row g-3 mt-4 pt-2">
                    <div class="col-4">
                        <div class="p-3 bg-white rounded-4 border">
                            <div class="h3 fw-bold mb-0" style="color: var(--navy)">{{ $stats['poliCount'] }}</div>
                            <small class="text-secondary">Poliklinik Aktif</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-white rounded-4 border">
                            <div class="h3 fw-bold mb-0" style="color: var(--teal)">{{ $stats['doctorCount'] }}</div>
                            <small class="text-secondary">Dokter Bertugas</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="p-3 bg-white rounded-4 border">
                            <div class="h3 fw-bold mb-0" style="color: var(--navy)">{{ $stats['todayVisitCount'] }}</div>
                            <small class="text-secondary">Kunjungan Hari Ini</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card-clean p-4">
                    <div class="hospital-photo-frame mb-3">
                        <img src="{{ asset('images/rs.jpeg') }}" alt="Gedung RS Sehat Sentosa">
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="iconbox"><i class="bi bi-hospital"></i></div>
                        <div>
                            <h4 class="fw-bold mb-0" style="color: var(--navy)">Layanan Digital Pasien</h4>
                            <small class="text-secondary">Tanpa antre lama di loket pendaftaran</small>
                        </div>
                    </div>
                    <div class="d-grid gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-5 mt-1"></i>
                            <div>
                                <div class="fw-semibold">Katalog Dokter &amp; Poliklinik Lengkap</div>
                                <small class="text-secondary">Filter berdasarkan poliklinik, bidang keahlian, dan biaya layanan.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-5 mt-1"></i>
                            <div>
                                <div class="fw-semibold">Nomor &amp; Kode Antrean Otomatis</div>
                                <small class="text-secondary">Validasi hari praktik &amp; kuota otomatis dengan kartu antrean cetak.</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <i class="bi bi-check-circle-fill text-success fs-5 mt-1"></i>
                            <div>
                                <div class="fw-semibold">Transparansi Administrasi Biaya</div>
                                <small class="text-secondary">Rincian biaya konsultasi dan administrasi terhitung otomatis.</small>
                            </div>
                        </div>
                    </div>
                    <hr class="my-4">
                    <form action="{{ route('public.queue') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="code" class="form-control" placeholder="Lacak Kode Antrean (cth: UMU-...)" required>
                        <button class="btn btn-main px-3" type="submit">Lacak</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section mint-bg">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <div class="eyebrow">Monitor Antrean Real-Time</div>
                <h2 class="fw-bold mb-0" style="color: var(--navy)">Status Antrean Poliklinik Hari Ini</h2>
            </div>
            <a href="{{ route('public.queue') }}" class="fw-bold" style="color: var(--teal)">
                Buka papan antrean lengkap <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-3">
            @forelse($queueBoard as $summary)
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">{{ $summary->getPoliCode() }}</span>
                            <small class="text-secondary">Estimasi ~{{ $summary->getEstimatedWaitMinutes() }} mnt</small>
                        </div>
                        <h5 class="fw-bold mb-3">{{ $summary->getPoliName() }}</h5>
                        <div class="p-3 rounded-3 bg-light d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-secondary">Antrean Aktif</span>
                            <span class="fw-bold fs-5" style="color: var(--teal)">
                                {{ $summary->getCurrentQueueCode() ?? 'Belum Ada' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>Menunggu: <strong class="text-dark">{{ $summary->getWaitingCount() }}</strong></span>
                            <span>Selesai: <strong class="text-success">{{ $summary->getCompletedCount() }}</strong></span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border">Belum ada data poliklinik yang tersedia.</div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="eyebrow">Tenaga Medis</div>
                <h2 class="fw-bold mb-0" style="color: var(--navy)">Dokter Kami</h2>
            </div>
            <a href="{{ route('public.doctors') }}" class="fw-bold" style="color: var(--teal)">
                Lihat katalog dokter <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="row g-4">
            @forelse($doctors as $doctor)
                <div class="col-md-6 col-lg-3">
                    <div class="card-clean">
                        <div class="doctor-avatar mb-3"><i class="bi bi-person-badge-fill"></i></div>
                        <h5 class="fw-bold mb-1">{{ $doctor->name }}</h5>
                        <div class="small fw-semibold mb-2" style="color: var(--teal)">{{ $doctor->specialization }}</div>
                        <p class="text-secondary small mb-3">
                            <i class="bi bi-hospital me-1"></i>{{ $doctor->poli->name ?? 'Poliklinik' }}
                        </p>
                        <div class="small text-secondary">
                            Tarif Konsul: <strong class="text-dark">{{ \App\Services\BillingService::formatRupiah((float) $doctor->consultation_fee) }}</strong>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-light">Belum ada data dokter.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="section soft-bg">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="eyebrow">Jadwal Praktik</div>
                <h2 class="fw-bold mb-0" style="color: var(--navy)">Jadwal Poliklinik Terdekat</h2>
            </div>
            <a href="{{ route('public.schedules') }}" class="fw-bold" style="color: var(--teal)">
                Lihat semua jadwal <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Hari</th>
                            <th>Jam Praktik</th>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Kuota</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $schedule->day }}</span></td>
                                <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                                <td class="fw-semibold">{{ $schedule->doctor->name ?? '-' }}</td>
                                <td>{{ $schedule->doctor->poli->name ?? '-' }}</td>
                                <td>{{ $schedule->quota }} pasien</td>
                                <td class="text-end">
                                    <a href="{{ auth()->check() ? route('my-visits.create', ['schedule_id' => $schedule->id]) : route('public.register') }}" class="btn btn-sm btn-main">
                                        Daftar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-secondary">Belum ada jadwal praktik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Fasilitas &amp; Layanan Unggulan</div>
            <h2 class="fw-bold" style="color: var(--navy)">Pelayanan Rumah Sakit Terpadu</h2>
            <p class="text-secondary mb-0">Didukung fasilitas medis modern untuk kenyamanan dan keselamatan pasien.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-ambulance"></i></div>
                    <h5 class="fw-bold">IGD &amp; Ambulans 24 Jam</h5>
                    <p class="text-secondary small mb-0">Penanganan kegawatdaruratan medis cepat dengan tim dokter jaga dan perawat terlatih setiap saat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-hospital"></i></div>
                    <h5 class="fw-bold">Poliklinik Rawat Jalan</h5>
                    <p class="text-secondary small mb-0">Tersedia {{ $stats['poliCount'] }} unit poliklinik umum dan spesialis dengan jadwal praktik teratur Senin–Sabtu.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-clipboard2-pulse"></i></div>
                    <h5 class="fw-bold">Laboratorium &amp; Radiologi</h5>
                    <p class="text-secondary small mb-0">Pemeriksaan darah lengkap, kimia klinik, USG, rontgen, serta EKG untuk mendukung diagnosis akurat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-capsule"></i></div>
                    <h5 class="fw-bold">Instalasi Farmasi 24 Jam</h5>
                    <p class="text-secondary small mb-0">Pelayanan resep rawat jalan, rawat inap, dan IGD dengan jaminan keaslian serta ketersediaan obat.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-bed"></i></div>
                    <h5 class="fw-bold">Rawat Inap &amp; Ruang ICU</h5>
                    <p class="text-secondary small mb-0">Kamar perawatan Kelas III hingga VIP yang nyaman serta ruang perawatan intensif termonitor.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold">BPJS &amp; Asuransi Mitra</h5>
                    <p class="text-secondary small mb-0">Menerima pasien umum, peserta BPJS Kesehatan, QRIS, transfer bank, maupun asuransi kesehatan mitra.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section soft-bg">
    <div class="container">
        <div class="text-center mb-5">
            <div class="eyebrow">Alur Pendaftaran Online</div>
            <h2 class="fw-bold" style="color: var(--navy)">3 Langkah Mudah Berobat</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><span class="fw-bold">1</span></div>
                    <h5 class="fw-bold">Pilih Jadwal &amp; Poli</h5>
                    <p class="text-secondary mb-0">Periksa ketersediaan dokter, poliklinik, dan hari praktik melalui menu Jadwal.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><span class="fw-bold">2</span></div>
                    <h5 class="fw-bold">Daftar &amp; Dapat Antrean</h5>
                    <p class="text-secondary mb-0">Masuk atau daftar akun pasien mandiri, isi keluhan, lalu sistem otomatis membuat kode antrean.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-clean">
                    <div class="iconbox mb-3"><span class="fw-bold">3</span></div>
                    <h5 class="fw-bold">Pantau &amp; Selesaikan Administrasi</h5>
                    <p class="text-secondary mb-0">Pantau giliran antrean di Monitor Antrean serta cetak kartu dan kuitansi administrasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
