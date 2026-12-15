@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Data Pasien</h3>
        <small class="text-muted">Kelola data identitas dan kontak pasien rumah sakit</small>
    </div>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Pasien
    </a>
</div>

<form method="GET" action="{{ route('patients.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Cari Nama / NIK / Telepon</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Masukkan kata kunci...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Jenis Kelamin</label>
            <select name="gender" class="form-select">
                <option value="">Semua</option>
                <option value="L" @selected(request('gender') === 'L')>Laki-laki</option>
                <option value="P" @selected(request('gender') === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
            <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama Pasien</th>
                    <th>Gender / Usia</th>
                    <th>Telepon</th>
                    <th>Kunjungan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $patient)
                    <tr>
                        <td><code>{{ $patient->nik }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $patient->name }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($patient->address, 45) }}</small>
                        </td>
                        <td>{{ $patient->gender === 'L' ? 'Laki-laki' : 'Perempuan' }} ({{ $patient->age ?? '-' }} thn)</td>
                        <td>{{ $patient->phone }}</td>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $patient->visits_count }}x</span></td>
                        <td class="text-end">
                            <a href="{{ route('patients.edit', $patient) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('patients.destroy', $patient) }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pasien ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pasien.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $patients->links() }}</div>
</div>
@endsection
