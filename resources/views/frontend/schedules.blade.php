@extends('frontend.layout')

@section('title', 'Jadwal Praktik')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Informasi Layanan</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Jadwal Praktik &amp; Kuota Dokter</h1>
        <p class="text-secondary mb-0">Saring jadwal berdasarkan hari atau poliklinik sebelum melakukan pendaftaran kunjungan.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" action="{{ route('public.schedules') }}" class="card-clean mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari Nama Dokter</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama dokter...">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Poliklinik</label>
                    <select name="poli_id" class="form-select">
                        <option value="">Semua Poliklinik</option>
                        @foreach($polis as $poli)
                            <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Hari Praktik</label>
                    <select name="day" class="form-select">
                        <option value="">Semua Hari</option>
                        @foreach($days as $day)
                            <option value="{{ $day }}" @selected(request('day') === $day)>{{ $day }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-main flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i>Filter</button>
                    <a href="{{ route('public.schedules') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dokter</th>
                            <th>Poliklinik</th>
                            <th>Hari</th>
                            <th>Jam Praktik</th>
                            <th>Kuota Harian</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $schedule->doctor->name ?? '-' }}</div>
                                    <small class="text-secondary">{{ $schedule->doctor->specialization ?? '-' }}</small>
                                </td>
                                <td>{{ $schedule->doctor->poli->name ?? '-' }}</td>
                                <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $schedule->day }}</span></td>
                                <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }} WIB</td>
                                <td>{{ $schedule->quota }} pasien</td>
                                <td class="text-end">
                                    <a href="{{ auth()->check() ? route('my-visits.create', ['schedule_id' => $schedule->id]) : route('public.register') }}" class="btn btn-sm btn-main">
                                        Daftar Sekarang
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Jadwal praktik belum tersedia untuk filter tersebut.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">{{ $schedules->links() }}</div>
    </div>
</section>
@endsection
