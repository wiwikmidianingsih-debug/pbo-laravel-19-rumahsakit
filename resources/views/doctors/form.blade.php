@extends('layouts.app')

@section('title', $doctor->exists ? 'Edit Dokter' : 'Tambah Dokter')

@section('content')
<h3 class="fw-bold mb-3">{{ $doctor->exists ? 'Edit' : 'Tambah' }} Data Dokter</h3>

<div class="card p-4">
    <form method="POST" action="{{ $doctor->exists ? route('doctors.update', $doctor) : route('doctors.store') }}">
        @csrf
        @if($doctor->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Poliklinik</label>
                <select name="poli_id" class="form-select" required>
                    @foreach($polis as $poli)
                        <option value="{{ $poli->id }}" @selected((string) old('poli_id', $doctor->poli_id) === (string) $poli->id)>
                            {{ $poli->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap &amp; Gelar</label>
                <input name="name" class="form-control" value="{{ old('name', $doctor->name) }}" required maxlength="120">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Bidang Spesialisasi</label>
                <input name="specialization" class="form-control" value="{{ old('specialization', $doctor->specialization) }}" required maxlength="120">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori Dokter</label>
                <select name="staff_type" class="form-select" required>
                    <option value="specialist" @selected(old('staff_type', $doctor->staff_type ?? 'specialist') === 'specialist')>Dokter Spesialis</option>
                    <option value="general" @selected(old('staff_type', $doctor->staff_type) === 'general')>Dokter Umum / Gigi</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Biaya Konsultasi Dasar (Rp)</label>
                <input type="number" name="consultation_fee" step="1000" min="0" class="form-control" value="{{ old('consultation_fee', $doctor->consultation_fee ?? 75000) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor SIP</label>
                <input name="sip" class="form-control" value="{{ old('sip', $doctor->sip) }}" required maxlength="50">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nomor Telepon</label>
                <input name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}" required maxlength="20">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Data</button>
            <a class="btn btn-outline-secondary" href="{{ route('doctors.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
