@extends('layouts.app')

@section('title', 'Jadwal Praktik')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Jadwal Praktik Dokter</h3>
        <small class="text-muted">Atur hari, jam praktik, dan kuota pasien harian tiap dokter</small>
    </div>
    <a href="{{ route('schedules.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Jadwal
    </a>
</div>

<form method="GET" action="{{ route('schedules.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari Nama Dokter</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama dokter...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Poliklinik</label>
            <select name="poli_id" class="form-select">
                <option value="">Semua Poli</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>
                        {{ $poli->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Hari</label>
            <select name="day" class="form-select">
                <option value="">Semua Hari</option>
                @foreach($days as $day)
                    <option value="{{ $day }}" @selected(request('day') === $day)>{{ $day }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Dokter</th>
                    <th>Poliklinik</th>
                    <th>Hari</th>
                    <th>Jam Praktik</th>
                    <th>Kuota</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                    <tr>
                        <td class="fw-semibold">{{ $schedule->doctor->name ?? '-' }}</td>
                        <td>{{ $schedule->doctor->poli->name ?? '-' }}</td>
                        <td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $schedule->day }}</span></td>
                        <td>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                        <td>{{ $schedule->quota }} pasien</td>
                        <td class="text-end">
                            <a href="{{ route('schedules.edit', $schedule) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada jadwal praktik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $schedules->links() }}</div>
</div>
@endsection
