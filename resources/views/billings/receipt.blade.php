@extends('layouts.app')

@section('title', 'Kuitansi Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ auth()->user()->isAdmin() ? route('billings.index') : route('my-visits') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer me-1"></i>Cetak Kuitansi
    </button>
</div>

<div class="card mx-auto p-4 p-md-5" style="max-width: 680px;">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">RS SEHAT SENTOSA</h4>
            <div class="text-muted small">SLIP ADMINISTRASI &amp; PEMBAYARAN PASIEN</div>
        </div>
        <div class="text-end">
            <div class="fw-bold">{{ $billing->invoice_number }}</div>
            <span class="badge {{ \App\Models\Billing::getStatusBadgeClass($billing->status) }}">{{ $billing->status }}</span>
        </div>
    </div>

    <dl class="row small mb-4">
        <dt class="col-4 text-muted">Nama Pasien</dt>
        <dd class="col-8 fw-semibold">{{ $billing->visit->patient->name }} (NIK: {{ $billing->visit->patient->nik }})</dd>
        <dt class="col-4 text-muted">Kode Antrean</dt>
        <dd class="col-8">{{ $billing->visit->queue_code }}</dd>
        <dt class="col-4 text-muted">Poliklinik / Dokter</dt>
        <dd class="col-8">{{ $billing->visit->poli->name }} &mdash; {{ $billing->visit->doctor->name }}</dd>
        <dt class="col-4 text-muted">Tanggal Kunjungan</dt>
        <dd class="col-8">{{ $billing->visit->visit_date->format('d-m-Y') }}</dd>
        <dt class="col-4 text-muted">Metode Pembayaran</dt>
        <dd class="col-8">{{ $billing->payment_method ?: 'Belum dipilih' }}</dd>
        <dt class="col-4 text-muted">Waktu Lunas</dt>
        <dd class="col-8">{{ $billing->paid_at ? $billing->paid_at->format('d-m-Y H:i') : '-' }}</dd>
    </dl>

    <table class="table table-bordered small mb-4">
        <thead>
            <tr>
                <th>Komponen Layanan</th>
                <th class="text-end">Nominal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Biaya Poliklinik &amp; Konsultasi ({{ $breakdown['staff_role'] }})</td>
                <td class="text-end">{{ \App\Services\BillingService::formatRupiah((float) $billing->consultation_fee) }}</td>
            </tr>
            <tr>
                <td>Biaya Administrasi Pendaftaran</td>
                <td class="text-end">{{ \App\Services\BillingService::formatRupiah((float) $billing->admin_fee) }}</td>
            </tr>
            <tr class="table-light fw-bold">
                <td>Total Tagihan</td>
                <td class="text-end">{{ \App\Services\BillingService::formatRupiah((float) $billing->amount) }}</td>
            </tr>
        </tbody>
    </table>

    @if($billing->notes)
        <p class="small text-muted mb-0"><strong>Catatan:</strong> {{ $billing->notes }}</p>
    @endif
</div>
@endsection
