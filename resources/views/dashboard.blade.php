@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@if($isAdmin)
    <div class="dashboard-hero-banner p-4 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="small text-uppercase fw-semibold opacity-75">RS Sehat Sentosa &bull; Panel Pengelola</div>
                <h3 class="fw-bold mb-1">Dashboard Pengelola Rumah Sakit</h3>
                <p class="mb-0 opacity-90">Ringkasan operasional pasien, poliklinik, kunjungan hari ini, dan administrasi.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('visits.create') }}" class="btn btn-light fw-semibold">
                    <i class="bi bi-plus-circle me-1"></i>Daftarkan Kunjungan
                </a>
                <a href="{{ route('reports') }}" class="btn btn-outline-light">
                    <i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Total Pasien</small>
                <div class="h2 fw-bold mb-0">{{ $patientCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Dokter Aktif</small>
                <div class="h2 fw-bold mb-0">{{ $doctorCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Poliklinik</small>
                <div class="h2 fw-bold mb-0">{{ $poliCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Kunjungan Hari Ini</small>
                <div class="h2 fw-bold text-primary mb-0">{{ $todayVisitCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Tagihan Belum Bayar</small>
                <div class="h2 fw-bold text-warning mb-0">{{ $unpaidCount }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="card p-3">
                <small class="text-muted">Pendapatan Lunas</small>
                <div class="h5 fw-bold text-success mb-0 mt-1">{{ \App\Services\BillingService::formatRupiah($paidRevenue) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Kunjungan Terbaru</h5>
                    <a href="{{ route('visits.index') }}" class="small fw-semibold text-decoration-none">Lihat semua &rarr;</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Poli / Dokter</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentVisits as $visit)
                                <tr>
                                    <td class="fw-semibold">{{ $visit->queue_code }}</td>
                                    <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                                    <td>{{ $visit->patient->name }}</td>
                                    <td>
                                        <div>{{ $visit->poli->name }}</div>
                                        <small class="text-muted">{{ $visit->doctor->name }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ \App\Models\Visit::getStatusBadgeClass($visit->status) }}">
                                            {{ $visit->status }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('visits.edit', $visit) }}" class="btn btn-sm btn-outline-primary">Proses</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada kunjungan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Antrean Poliklinik Hari Ini</h5>
                    <a href="{{ route('public.queue') }}" class="small fw-semibold text-decoration-none">Monitor Publik &rarr;</a>
                </div>
                <div class="d-grid gap-2">
                    @foreach($queueBoard as $summary)
                        <div class="p-3 rounded-3 bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">{{ $summary->getPoliName() }}</div>
                                <small class="text-muted">Menunggu: {{ $summary->getWaitingCount() }} | Selesai: {{ $summary->getCompletedCount() }}</small>
                            </div>
                            <span class="badge bg-success fs-6">{{ $summary->getCurrentQueueCode() ?? '-' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@else
    <div class="dashboard-hero-banner p-4 mb-4 shadow-sm">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <div class="small text-uppercase fw-semibold opacity-75">Portal Pasien RS Sehat Sentosa</div>
                <h3 class="fw-bold mb-1">Selamat Datang, {{ auth()->user()->name }}</h3>
                <p class="mb-0 opacity-90">
                    @if($patient)
                        NIK: <strong>{{ $patient->nik }}</strong> &bull; Telepon: {{ $patient->phone }}
                    @else
                        Kelola pendaftaran kunjungan dan pantau antrean Anda secara online
                    @endif
                </p>
            </div>
            <a href="{{ route('my-visits.create') }}" class="btn btn-light fw-semibold">
                <i class="bi bi-calendar-plus me-1"></i>Daftar Kunjungan Baru
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-muted">Total Riwayat Kunjungan</small>
                <div class="h2 fw-bold mb-0">{{ $totalMyVisits }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-muted">Tagihan Belum Dibayar</small>
                <div class="h2 fw-bold text-warning mb-0">{{ $unpaidBillings }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <small class="text-muted">Antrean Aktif Anda</small>
                <div class="h4 fw-bold text-success mb-0 mt-1">
                    {{ $activeVisit ? $activeVisit->queue_code . ' (' . $activeVisit->status . ')' : 'Tidak ada antrean aktif' }}
                </div>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Riwayat Kunjungan Saya</h5>
            <a href="{{ route('my-visits') }}" class="small fw-semibold text-decoration-none">Lihat semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Kode Antrean</th>
                        <th>Tanggal</th>
                        <th>Poliklinik &amp; Dokter</th>
                        <th>Status</th>
                        <th>Tagihan</th>
                        <th class="text-end">Dokumen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myVisits as $visit)
                        <tr>
                            <td class="fw-semibold">{{ $visit->queue_code }}</td>
                            <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                            <td>
                                <div>{{ $visit->poli->name }}</div>
                                <small class="text-muted">{{ $visit->doctor->name }}</small>
                            </td>
                            <td>
                                <span class="badge {{ \App\Models\Visit::getStatusBadgeClass($visit->status) }}">{{ $visit->status }}</span>
                            </td>
                            <td>
                                @if($visit->billing)
                                    <div>{{ \App\Services\BillingService::formatRupiah((float) $visit->billing->amount) }}</div>
                                    <span class="badge {{ \App\Models\Billing::getStatusBadgeClass($visit->billing->status) }}">{{ $visit->billing->status }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('visits.ticket', $visit) }}" class="btn btn-sm btn-outline-primary">Tiket</a>
                                @if($visit->billing)
                                    <a href="{{ route('billings.receipt', $visit->billing) }}" class="btn btn-sm btn-outline-secondary">Kuitansi</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada riwayat kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
