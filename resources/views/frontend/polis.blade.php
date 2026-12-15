@extends('frontend.layout')

@section('title', 'Poliklinik')

@section('content')
<section class="page-head">
    <div class="container">
        <div class="eyebrow">Unit Pelayanan</div>
        <h1 class="fw-bold mb-2" style="color: var(--navy)">Layanan Poliklinik</h1>
        <p class="text-secondary mb-0">Daftar lengkap unit poliklinik rawat jalan beserta lokasi ruang, tarif layanan, dan jumlah dokter tersedia.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <form method="GET" action="{{ route('public.polis') }}" class="card-clean mb-4">
            <div class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label fw-semibold">Cari Poliklinik</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, kode, atau layanan poliklinik...">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button class="btn btn-main flex-grow-1" type="submit"><i class="bi bi-search me-1"></i>Cari</button>
                    <a href="{{ route('public.polis') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </div>
        </form>

        <div class="row g-4">
            @forelse($polis as $poli)
                <div class="col-md-6 col-lg-4">
                    <div class="card-clean d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="iconbox"><i class="bi bi-heart-pulse"></i></div>
                            <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle">{{ $poli->code }}</span>
                        </div>
                        <h5 class="fw-bold mb-1">{{ $poli->name }}</h5>
                        @if($poli->location_room)
                            <div class="small text-success fw-semibold mb-2">
                                <i class="bi bi-geo-alt me-1"></i>{{ $poli->location_room }}
                            </div>
                        @endif
                        <p class="text-secondary small flex-grow-1">{{ $poli->description ?: 'Pelayanan kesehatan terpadu oleh tenaga medis profesional.' }}</p>
                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-secondary d-block">{{ $poli->doctors_count }} dokter tersedia</small>
                                <strong style="color: var(--teal)">Tarif Poli {{ \App\Services\BillingService::formatRupiah((float) $poli->base_fee) }}</strong>
                            </div>
                            <a href="{{ route('public.doctors', ['poli_id' => $poli->id]) }}" class="btn btn-sm btn-outline-navy">
                                Dokter
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info">Data poliklinik tidak ditemukan.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $polis->links() }}</div>
    </div>
</section>
@endsection
