@extends('layouts.app')

@section('title', 'Laporan Kunjungan & Administrasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Laporan Rekapitulasi Kunjungan &amp; Keuangan</h3>
        <small class="text-muted">Ringkasan data kunjungan pasien dan pendapatan administrasi rumah sakit</small>
    </div>
    <button class="btn btn-primary no-print" onclick="window.print()">
        <i class="bi bi-printer me-1"></i>Cetak Laporan
    </button>
</div>

<form method="GET" action="{{ route('reports') }}" class="card p-3 mb-3 no-print">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Poliklinik</label>
            <select name="poli_id" class="form-select">
                <option value="">Semua</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>{{ $poli->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Tampilkan</button>
            <a href="{{ route('reports') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <small class="text-muted">Total Kunjungan</small>
            <div class="h3 fw-bold mb-0">{{ $summary['totalVisits'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <small class="text-muted">Kunjungan Selesai</small>
            <div class="h3 fw-bold text-success mb-0">{{ $summary['completedVisits'] }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <small class="text-muted">Pendapatan Lunas</small>
            <div class="h5 fw-bold text-success mb-0 mt-1">{{ \App\Services\BillingService::formatRupiah($summary['paidAmount']) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card p-3">
            <small class="text-muted">Tagihan Belum Dibayar</small>
            <div class="h5 fw-bold text-warning mb-0 mt-1">{{ \App\Services\BillingService::formatRupiah($summary['unpaidAmount']) }}</div>
        </div>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered align-middle mb-0 small">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Antrean</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Poliklinik</th>
                    <th>Status Kunjungan</th>
                    <th>Tagihan</th>
                    <th>Status Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visits as $visit)
                    <tr>
                        <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                        <td class="fw-semibold">{{ $visit->queue_code }}</td>
                        <td>{{ $visit->patient->name }}</td>
                        <td>{{ $visit->doctor->name }}</td>
                        <td>{{ $visit->poli->name }}</td>
                        <td>{{ $visit->status }}</td>
                        <td>{{ $visit->billing ? \App\Services\BillingService::formatRupiah((float) $visit->billing->amount) : '-' }}</td>
                        <td>{{ $visit->billing->status ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data untuk filter laporan ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
