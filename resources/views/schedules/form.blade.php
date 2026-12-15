@extends('layouts.app')

@section('title', $schedule->exists ? 'Edit Jadwal' : 'Tambah Jadwal')

@section('content')
<h3 class="fw-bold mb-3">{{ $schedule->exists ? 'Edit' : 'Tambah' }} Jadwal Praktik</h3>

<div class="card p-4">
    <form method="POST" action="{{ $schedule->exists ? route('schedules.update', $schedule) : route('schedules.store') }}">
        @csrf
        @if($schedule->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Dokter &amp; Poliklinik</label>
                <select name="doctor_id" class="form-select" required>
                    @foreach($doctors as $doctor)
                        <option value="{{ $doctor->id }}" @selected((string) old('doctor_id', $schedule->doctor_id) === (string) $doctor->id)>
                            {{ $doctor->name }} ({{ $doctor->poli->name ?? '-' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hari Praktik</label>
                <select name="day" class="form-select" required>
                    @foreach($days as $day)
                        <option value="{{ $day }}" @selected(old('day', $schedule->day) === $day)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Mulai</label>
                <input type="time" name="start_time" class="form-control" value="{{ old('start_time', $schedule->start_time ? substr($schedule->start_time, 0, 5) : '08:00') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jam Selesai</label>
                <input type="time" name="end_time" class="form-control" value="{{ old('end_time', $schedule->end_time ? substr($schedule->end_time, 0, 5) : '12:00') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kuota Maksimal</label>
                <input type="number" name="quota" min="1" max="100" class="form-control" value="{{ old('quota', $schedule->quota ?? 20) }}" required>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Jadwal</button>
            <a class="btn btn-outline-secondary" href="{{ route('schedules.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
