@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Data Dokter</h3>
        <small class="text-muted">Kelola tenaga medis dokter, kategori layanan, SIP, dan biaya konsultasi</small>
    </div>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Dokter
    </a>
</div>

<form method="GET" action="{{ route('doctors.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Cari Nama / Spesialisasi / SIP</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari dokter...">
        </div>
        <div class="col-md-4">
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
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Kategori Dokter</th>
                    <th>SIP</th>
                    <th>Biaya Konsul</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctors as $doctor)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $doctor->name }}</div>
                            <small class="text-muted">{{ $doctor->specialization }}</small>
                        </td>
                        <td>{{ $doctor->poli->name ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $doctor->staff_type === 'specialist' ? 'bg-primary-subtle text-primary-emphasis' : 'bg-success-subtle text-success-emphasis' }}">
                                {{ $doctor->staff_type === 'specialist' ? 'Dokter Spesialis' : 'Dokter Umum' }}
                            </span>
                        </td>
                        <td><code>{{ $doctor->sip }}</code></td>
                        <td>{{ \App\Services\BillingService::formatRupiah((float) $doctor->consultation_fee) }}</td>
                        <td class="text-end">
                            <a href="{{ route('doctors.edit', $doctor) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('doctors.destroy', $doctor) }}" class="d-inline" onsubmit="return confirm('Hapus data dokter ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $doctors->links() }}</div>
</div>
@endsection
