@extends('frontend.layout')

@section('title', 'Katalog Dokter')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Tenaga Medis</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Katalog Dokter &amp; Spesialis</h1>
        <p class="text-secondary mb-0">Temukan dokter sesuai kebutuhan poliklinik dan bidang keahlian Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" action="{{ route('public.doctors') }}" class="card-clean mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Cari Dokter / Spesialisasi / SIP</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: Nadia, Anak, SIP...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Poliklinik</label>
                    <select name="poli_id" class="form-select">
                        <option value="">Semua Poliklinik</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-main flex-grow-1" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
                    <a href="{{ route('public.doctors') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="row g-4">
            @forelse($doctors as $doctor)
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean d-flex flex-column">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="doctor-avatar"><i class="bi bi-person-fill"></i></div>
                            <div>
                                <span class="badge {{ $doctor->staff_type === 'specialist' ? 'bg-primary-subtle text-primary-emphasis' : 'bg-success-subtle text-success-emphasis' }} mb-1">
                                    {{ $doctor->staff_type === 'specialist' ? 'Dokter Spesialis' : 'Dokter Umum / Gigi' }}
                                </span>
                                <h5 class="fw-bold mb-0">{{ $doctor->name }}</h5>
                            </div>
                        </div>
                        <p class="fw-semibold small mb-1" style="color: var(--teal)">{{ $doctor->specialization }}</p>
                        <p class="text-secondary small mb-2"><i class="bi bi-hospital me-1"></i>{{ $doctor->poli->name ?? '-' }}</p>
                        <p class="text-secondary small mb-3"><i class="bi bi-award me-1"></i>SIP: {{ $doctor->sip }}</p>

                        <div class="p-3 bg-light rounded-3 small mb-3">
                            <div class="fw-semibold mb-1">Jadwal Praktik:</div>
                            @forelse($doctor->schedules as $schedule)
                                <div class="text-secondary">
                                    {{ $schedule->day }} ({{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }})
                                </div>
                            @empty
                                <div class="text-muted">Belum ada jadwal terdaftar.</div>
                            @endforelse
                        </div>

                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <div>
                                <small class="text-secondary d-block">Jasa Konsultasi</small>
                                <strong>{{ \App\Services\BillingService::formatRupiah((float) $doctor->consultation_fee) }}</strong>
                            </div>
                            <a href="{{ route('public.schedules', ['q' => $doctor->name]) }}" class="btn btn-sm btn-main">
                                Lihat Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Tidak ada dokter yang cocok dengan filter pencarian.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $doctors->links() }}</div>
    </div>
</section>
@endsection
