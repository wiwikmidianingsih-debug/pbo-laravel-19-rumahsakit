@extends('frontend.layout')

@section('title', 'Profil Rumah Sakit')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Tentang Kami</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Profil RS Sehat Sentosa</h1>
        <p class="text-secondary mb-0">Pelayanan kesehatan terintegrasi dengan standar mutu klinis, keselamatan pasien, dan manajemen layanan modern.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4 align-items-stretch mb-5">
            <div class="col-lg-6">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-bullseye"></i></div>
                    <h4 class="fw-bold mb-2" style="color: var(--navy)">Visi &amp; Misi Pelayanan</h4>
                    <p class="text-secondary">
                        Menjadi rumah sakit rujukan yang unggul dalam pelayanan kesehatan yang ramah, cepat, transparan,
                        dan terpercaya bagi seluruh lapisan masyarakat.
                    </p>
                    <ul class="text-secondary mb-0 d-grid gap-2">
                        <li>Menyediakan {{ $poliCount }} unit poliklinik dengan {{ $doctorCount }} dokter spesialis dan umum.</li>
                        <li>Menghadirkan IGD 24 jam, rawat inap, laboratorium, radiologi, dan farmasi terpadu.</li>
                        <li>Memastikan antrean kunjungan dan biaya administrasi terkelola secara transparan.</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card-clean">
                    <div class="iconbox mb-3"><i class="bi bi-hospital"></i></div>
                    <h4 class="fw-bold mb-2" style="color: var(--navy)">Fasilitas &amp; Unit Penunjang</h4>
                    <p class="text-secondary">
                        RS Sehat Sentosa didukung fasilitas kesehatan lengkap untuk menunjang diagnosa, tindakan medis, dan pemulihan pasien secara menyeluruh.
                    </p>
                    <div class="row g-2 small text-secondary">
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>IGD &amp; Ambulans 24 Jam</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>Instalasi Rawat Inap</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>Ruang Operasi &amp; ICU</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>Laboratorium Klinik</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>Radiologi &amp; USG</div>
                        <div class="col-6"><i class="bi bi-check-circle-fill text-success me-1"></i>Farmasi 24 Jam</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <div class="eyebrow">Tim Medis Kami</div>
            <h3 class="fw-bold" style="color: var(--navy)">Profil Tugas Tenaga Medis</h3>
        </div>
        <div class="row g-3">
            @foreach($staffProfiles as $staff)
                <div class="col-md-6">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">
                                {{ $staff->getRoleLabel() }}
                            </span>
                            <span class="fw-bold" style="color: var(--teal)">
                                {{ \App\Services\BillingService::formatRupiah($staff->calculateServiceFee()) }}
                            </span>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $staff->getName() }}</h5>
                        <div class="small text-secondary mb-2">{{ $staff->getSpecialization() }}</div>
                        <p class="small text-secondary mb-0">{{ $staff->getDuty() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
