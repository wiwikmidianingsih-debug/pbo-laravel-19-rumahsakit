@extends('layouts.app')

@section('title', 'Data Poliklinik')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Data Poliklinik</h3>
        <small class="text-muted">Kelola unit poliklinik beserta tarif dasar layanan</small>
    </div>
    <a href="{{ route('polis.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>Tambah Poliklinik
    </a>
</div>

<form method="GET" action="{{ route('polis.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-9">
            <label class="form-label small fw-semibold">Cari Nama / Kode Poli</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Contoh: UMU atau Poli Umum...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
            <a href="{{ route('polis.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Poliklinik</th>
                    <th>Lokasi / Ruang</th>
                    <th>Tarif Dasar Poli</th>
                    <th>Jumlah Dokter</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($polis as $poli)
                    <tr>
                        <td><span class="badge bg-info-subtle text-info-emphasis">{{ $poli->code }}</span></td>
                        <td>
                            <div class="fw-semibold">{{ $poli->name }}</div>
                            <small class="text-muted">{{ \Illuminate\Support\Str::limit($poli->description, 50) }}</small>
                        </td>
                        <td>{{ $poli->location_room ?: '-' }}</td>
                        <td>{{ \App\Services\BillingService::formatRupiah((float) $poli->base_fee) }}</td>
                        <td>{{ $poli->doctors_count }} dokter</td>
                        <td class="text-end">
                            <a href="{{ route('polis.edit', $poli) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form method="POST" action="{{ route('polis.destroy', $poli) }}" class="d-inline" onsubmit="return confirm('Hapus poliklinik ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data poliklinik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $polis->links() }}</div>
</div>
@endsection
