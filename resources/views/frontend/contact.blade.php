@extends('frontend.layout')

@section('title', 'Kontak & Lokasi')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Hubungi Kami</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Kontak &amp; Informasi Layanan</h1>
        <p class="text-secondary mb-0">Informasi alamat rumah sakit, layanan gawat darurat, jam praktik poliklinik, dan waktu besuk pasien.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-geo-alt"></i></div>
                    <h5 class="fw-bold">Alamat Rumah Sakit</h5>
                    <p class="text-secondary small mb-0">Jl. Kesehatan No. 10, Bandar Lampung, Provinsi Lampung 35141</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-telephone"></i></div>
                    <h5 class="fw-bold">Telepon &amp; IGD 24 Jam</h5>
                    <p class="text-secondary small mb-1">Call Center: (0721) 123-456</p>
                    <p class="text-danger small fw-semibold mb-0">IGD &amp; Ambulans: 119</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-clock"></i></div>
                    <h5 class="fw-bold">Jam Poliklinik</h5>
                    <p class="text-secondary small mb-1">Senin – Jumat: 08.00 – 17.00 WIB</p>
                    <p class="text-secondary small mb-0">Sabtu: 08.00 – 13.00 WIB</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-people"></i></div>
                    <h5 class="fw-bold">Jam Besuk Rawat Inap</h5>
                    <p class="text-secondary small mb-1">Pagi: 10.00 – 12.00 WIB</p>
                    <p class="text-secondary small mb-0">Sore: 17.00 – 19.00 WIB</p>
                </div>
            </div>
        </div>

        <div class="card-clean">
            <h5 class="fw-bold mb-2" style="color: var(--navy)">Informasi Pendaftaran Pasien</h5>
            <p class="text-secondary small mb-3">
                Masyarakat umum dapat membuat akun pasien secara mandiri melalui halaman pendaftaran untuk memesan jadwal poliklinik tanpa antre di loket awal.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('register') }}" class="btn btn-main">Daftar Akun Pasien</a>
                <a href="{{ route('public.schedules') }}" class="btn btn-outline-navy">Lihat Jadwal Dokter</a>
            </div>
        </div>
    </div>
</section>
@endsection
