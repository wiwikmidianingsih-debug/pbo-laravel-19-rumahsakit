@extends('layouts.app')

@section('title', 'Kartu Antrean')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <a href="{{ auth()->user()->isAdmin() ? route('visits.index') : route('my-visits') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <div class="d-flex gap-2">
        @if($visit->billing)
            <a href="{{ route('billings.receipt', $visit->billing) }}" class="btn btn-outline-primary">Lihat Kuitansi</a>
        @endif
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i>Cetak Kartu Antrean
        </button>
    </div>
</div>

<div class="card mx-auto p-4 p-md-5" style="max-width: 620px;">
    <div class="text-center border-bottom pb-3 mb-4">
        <h4 class="fw-bold mb-1">RS SEHAT SENTOSA</h4>
        <div class="text-muted small">KARTU ANTREAN PENDAFTARAN RAWAT JALAN</div>
    </div>

    <div class="text-center p-4 rounded-4 mb-4" style="background: #f0fdf4; border: 2px dashed #15803d;">
        <div class="small text-uppercase text-muted fw-semibold">Kode Antrean</div>
        <div class="display-5 fw-bold my-1" style="color: #15803d">{{ $visit->queue_code }}</div>
        <div class="fw-semibold">Nomor Urut #{{ $visit->queue_number }} &bull; Status: {{ $visit->status }}</div>
    </div>

    <dl class="row small mb-4">
        <dt class="col-4 text-muted">Nama Pasien</dt>
        <dd class="col-8 fw-semibold">{{ $visit->patient->name }} ({{ $visit->patient->nik }})</dd>
        <dt class="col-4 text-muted">Poliklinik</dt>
        <dd class="col-8">{{ $visit->poli->name }}</dd>
        <dt class="col-4 text-muted">Dokter Tujuan</dt>
        <dd class="col-8">{{ $visit->doctor->name }}</dd>
        <dt class="col-4 text-muted">Tanggal &amp; Jam</dt>
        <dd class="col-8">{{ $visit->visit_date->format('d-m-Y') }} ({{ $visit->schedule->day }}, {{ substr($visit->schedule->start_time, 0, 5) }} - {{ substr($visit->schedule->end_time, 0, 5) }})</dd>
        <dt class="col-4 text-muted">Keluhan</dt>
        <dd class="col-8">{{ $visit->complaint }}</dd>
        @if($visit->diagnosis)
            <dt class="col-4 text-muted">Catatan Medis</dt>
            <dd class="col-8">{{ $visit->diagnosis }}</dd>
        @endif
    </dl>

    <div class="p-3 bg-light rounded-3 small text-muted text-center">
        Harap datang 15 menit sebelum jadwal praktik dimulai dan tunjukkan kartu ini di loket pendaftaran.
    </div>
</div>
@endsection
