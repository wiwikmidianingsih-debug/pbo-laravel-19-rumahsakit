@extends('layouts.app')

@section('title', 'Data Kunjungan & Antrean')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Data Kunjungan &amp; Antrean</h3>
        <small class="text-muted">Kelola antrean pasien, status pemeriksaan, dan catatan diagnosis</small>
    </div>
    <a href="{{ route('visits.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Daftar Kunjungan
    </a>
</div>

<form method="GET" action="{{ route('visits.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Cari Kode / Pasien / Dokter</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Kode antrean atau nama...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Poliklinik</label>
            <select name="poli_id" class="form-select">
                <option value="">Semua Poliklinik</option>
                @foreach($polis as $poli)
                    <option value="{{ $poli->id }}" @selected((string) request('poli_id') === (string) $poli->id)>
                        {{ $poli->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                @foreach($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tanggal</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
            <a href="{{ route('visits.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Antrean</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter / Poli</th>
                    <th>Status</th>
                    <th>Tagihan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visits as $visit)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $visit->queue_code }}</div>
                            <small class="text-muted">Urut #{{ $visit->queue_number }}</small>
                        </td>
                        <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                        <td>
                            <div class="fw-semibold">{{ $visit->patient->name }}</div>
                            <small class="text-muted">{{ $visit->patient->nik }}</small>
                        </td>
                        <td>
                            <div>{{ $visit->doctor->name }}</div>
                            <small class="text-muted">{{ $visit->poli->name }}</small>
                        </td>
                        <td>
                            <span class="badge {{ \App\Models\Visit::getStatusBadgeClass($visit->status) }}">
                                {{ $visit->status }}
                            </span>
                        </td>
                        <td>
                            @if($visit->billing)
                                <span class="badge {{ \App\Models\Billing::getStatusBadgeClass($visit->billing->status) }}">
                                    {{ $visit->billing->status }}
                                </span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('visits.ticket', $visit) }}" class="btn btn-sm btn-outline-secondary">Tiket</a>
                            <a href="{{ route('visits.edit', $visit) }}" class="btn btn-sm btn-outline-primary">Proses</a>
                            <form method="POST" action="{{ route('visits.destroy', $visit) }}" class="d-inline" onsubmit="return confirm('Hapus data kunjungan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $visits->links() }}</div>
</div>
@endsection
