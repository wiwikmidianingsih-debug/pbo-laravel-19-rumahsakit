@extends('layouts.app')

@section('title', 'Proses Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Proses Pemeriksaan &amp; Status Kunjungan</h3>
        <small class="text-muted">Kode Antrean: <strong>{{ $visit->queue_code }}</strong></small>
    </div>
    <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Informasi Pasien &amp; Jadwal</h5>
            <dl class="row mb-0 small">
                <dt class="col-4 text-muted">Pasien</dt>
                <dd class="col-8 fw-semibold">{{ $visit->patient->name }}</dd>
                <dt class="col-4 text-muted">NIK</dt>
                <dd class="col-8">{{ $visit->patient->nik }}</dd>
                <dt class="col-4 text-muted">Poliklinik</dt>
                <dd class="col-8">{{ $visit->poli->name }}</dd>
                <dt class="col-4 text-muted">Dokter</dt>
                <dd class="col-8">{{ $visit->doctor->name }}</dd>
                <dt class="col-4 text-muted">Tanggal</dt>
                <dd class="col-8">{{ $visit->visit_date->format('d-m-Y') }} (Antrean #{{ $visit->queue_number }})</dd>
                <dt class="col-4 text-muted">Keluhan</dt>
                <dd class="col-8">{{ $visit->complaint }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">Pembaruan Status &amp; Catatan Diagnosis</h5>
            <form method="POST" action="{{ route('visits.update', $visit) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Kunjungan</label>
                    <select name="status" class="form-select" required>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $visit->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan Pemeriksaan / Diagnosis</label>
                    <textarea name="diagnosis" rows="4" class="form-control" placeholder="Catat hasil pemeriksaan dokter atau tindak lanjut...">{{ old('diagnosis', $visit->diagnosis) }}</textarea>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Simpan Perubahan</button>
                    @if($visit->billing)
                        <a href="{{ route('billings.edit', $visit->billing) }}" class="btn btn-outline-success">Kelola Administrasi</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
