@extends('layouts.app')

@section('title', 'Daftar Kunjungan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Pendaftaran Kunjungan Berobat</h3>
        <small class="text-muted">Pilih jadwal dokter dan tanggal kunjungan sesuai hari praktik</small>
    </div>
    <a href="{{ auth()->user()->isAdmin() ? route('visits.index') : route('my-visits') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card p-4">
    <form method="POST" action="{{ auth()->user()->isAdmin() ? route('visits.store') : route('my-visits.store') }}">
        @csrf

        @if(auth()->user()->isAdmin())
            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Pasien</label>
                <select name="patient_id" class="form-select" required>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" @selected((string) old('patient_id') === (string) $patient->id)>
                            {{ $patient->name }} (NIK: {{ $patient->nik }})
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <div class="mb-3">
            <label class="form-label fw-semibold">Pilih Jadwal Dokter &amp; Poliklinik</label>
            <select name="schedule_id" class="form-select" required>
                @foreach($schedules as $schedule)
                    @php
                        $basePoliFee = (float) ($schedule->doctor->poli->base_fee ?? 75000);
                        $docFee = (float) ($schedule->doctor->consultation_fee ?? 50000);
                        $specialistAllowance = $schedule->doctor->staff_type === 'specialist' ? 25000 : 0;
                        $estimatedTotal = $basePoliFee + $docFee + $specialistAllowance + $adminFee;
                    @endphp
                    <option value="{{ $schedule->id }}" @selected((string) old('schedule_id', $selectedScheduleId) === (string) $schedule->id)>
                        {{ $schedule->day }} ({{ substr($schedule->start_time, 0, 5) }}-{{ substr($schedule->end_time, 0, 5) }})
                        — {{ $schedule->doctor->name }} | {{ $schedule->doctor->poli->name }}
                        | Est. {{ \App\Services\BillingService::formatRupiah($estimatedTotal) }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Catatan: Tanggal kunjungan yang dipilih harus sesuai dengan hari praktik jadwal dokter.</small>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Kunjungan</label>
                <input type="date" name="visit_date" min="{{ date('Y-m-d') }}" value="{{ old('visit_date', date('Y-m-d')) }}" class="form-control" required>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Keluhan Utama Pasien</label>
                <textarea name="complaint" rows="3" class="form-control" placeholder="Tuliskan keluhan kesehatan yang dirasakan..." required>{{ old('complaint') }}</textarea>
            </div>
        </div>

        <div class="alert alert-info small mb-4">
            <i class="bi bi-info-circle me-1"></i>
            Nomor &amp; kode antrean serta rincian tagihan administrasi (termasuk biaya admin {{ \App\Services\BillingService::formatRupiah($adminFee) }})
            akan dihitung secara otomatis oleh sistem pendaftaran rumah sakit.
        </div>

        <button class="btn btn-primary px-4">Ajukan Pendaftaran</button>
    </form>
</div>
@endsection
