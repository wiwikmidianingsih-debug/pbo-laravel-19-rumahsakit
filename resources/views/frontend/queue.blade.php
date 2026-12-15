@extends('frontend.layout')

@section('title', 'Monitor Antrean Poliklinik')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Fitur Khusus Rumah Sakit</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Monitor Antrean Poliklinik</h1>
        <p class="text-secondary mb-0">Pantau nomor antrean yang sedang dilayani, sisa antrean menunggu, atau lacak kode antrean Anda.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" action="{{ route('public.queue') }}" class="card-clean mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Lacak Kode Antrean</label>
                    <input type="text" name="code" value="{{ request('code') }}" class="form-control" placeholder="Contoh: UMU-{{ date('Ymd') }}-001">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Tanggal</label>
                    <input type="date" name="date" value="{{ $date }}" class="form-control">
                </div>
                <div class="col-md-3">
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
                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-main flex-grow-1" type="submit">Tampilkan</button>
                </div>
            </div>
        </form>

        @if(request()->filled('code'))
            @if($trackedVisit)
                <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <div class="small text-uppercase fw-bold">Hasil Pelacakan Antrean</div>
                            <h4 class="fw-bold mb-1">{{ $trackedVisit->queue_code }} (No. Antrean #{{ $trackedVisit->queue_number }})</h4>
                            <p class="mb-0">
                                <strong>{{ $trackedVisit->poli->name }}</strong> &bull; {{ $trackedVisit->doctor->name }} &bull;
                                Tanggal {{ $trackedVisit->visit_date->format('d-m-Y') }}
                            </p>
                        </div>
                        <div class="text-md-end">
                            <span class="badge {{ \App\Models\Visit::getStatusBadgeClass($trackedVisit->status) }} fs-6 px-3 py-2">
                                Status: {{ $trackedVisit->status }}
                            </span>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-warning mb-4">
                    Kode antrean <strong>{{ request('code') }}</strong> tidak ditemukan. Pastikan penulisan kode sesuai dengan kartu antrean Anda.
                </div>
            @endif
        @endif

        <div class="row g-4">
            @forelse($queueBoard as $summary)
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">{{ $summary->getPoliCode() }}</span>
                            <span class="small text-secondary"><i class="bi bi-clock me-1"></i>~{{ $summary->getEstimatedWaitMinutes() }} menit tunggu</span>
                        </div>
                        <h4 class="fw-bold mb-3">{{ $summary->getPoliName() }}</h4>
                        <div class="p-4 rounded-4 text-center mb-3" style="background: #f0fdf4; border: 1px dashed #15803d;">
                            <div class="small text-secondary mb-1">Nomor Antrean Saat Ini</div>
                            <div class="display-6 fw-bold" style="color: var(--teal)">
                                {{ $summary->getCurrentQueueCode() ?? '-' }}
                            </div>
                        </div>
                        <div class="row text-center g-2">
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="fw-bold fs-5">{{ $summary->getWaitingCount() }}</div>
                                    <small class="text-secondary">Menunggu</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 rounded-3 bg-light">
                                    <div class="fw-bold fs-5 text-success">{{ $summary->getCompletedCount() }}</div>
                                    <small class="text-secondary">Selesai</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-info">Belum ada data poliklinik.</div></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
