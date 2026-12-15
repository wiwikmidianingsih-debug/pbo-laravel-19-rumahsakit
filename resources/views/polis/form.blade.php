@extends('layouts.app')

@section('title', $poli->exists ? 'Edit Poliklinik' : 'Tambah Poliklinik')

@section('content')
<h3 class="fw-bold mb-3">{{ $poli->exists ? 'Edit' : 'Tambah' }} Poliklinik</h3>

<div class="card p-4">
    <form method="POST" action="{{ $poli->exists ? route('polis.update', $poli) : route('polis.store') }}">
        @csrf
        @if($poli->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Kode Poli (Singkat)</label>
                <input name="code" class="form-control text-uppercase" value="{{ old('code', $poli->code) }}" placeholder="UMU" required maxlength="20">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-semibold">Nama Poliklinik</label>
                <input name="name" class="form-control" value="{{ old('name', $poli->name) }}" placeholder="Poli Umum" required maxlength="100">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tarif Dasar Poli (Rp)</label>
                <input type="number" name="base_fee" step="1000" min="0" class="form-control" value="{{ old('base_fee', $poli->base_fee ?? 75000) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Lokasi / Ruangan Poli</label>
                <input name="location_room" class="form-control" value="{{ old('location_room', $poli->location_room) }}" placeholder="Gedung A Lt. 1 - Ruang 101" maxlength="100">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi Layanan</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $poli->description) }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Data</button>
            <a class="btn btn-outline-secondary" href="{{ route('polis.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
