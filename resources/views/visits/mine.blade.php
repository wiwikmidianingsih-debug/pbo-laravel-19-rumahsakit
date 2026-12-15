@extends('layouts.app')

@section('title', 'Kunjungan Saya')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Riwayat Kunjungan Saya</h3>
        <small class="text-muted">Pasien: {{ $patient->name }} (NIK: {{ $patient->nik }})</small>
    </div>
    <a href="{{ route('my-visits.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-1"></i>Daftar Berobat
    </a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode Antrean</th>
                    <th>Tanggal</th>
                    <th>Poliklinik &amp; Dokter</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Administrasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visits as $visit)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $visit->queue_code }}</div>
                            <small class="text-muted">Nomor #{{ $visit->queue_number }}</small>
                        </td>
                        <td>{{ $visit->visit_date->format('d-m-Y') }}</td>
                        <td>
                            <div>{{ $visit->poli->name }}</div>
                            <small class="text-muted">{{ $visit->doctor->name }}</small>
                        </td>
                        <td>{{ \Illuminate\Support\Str::limit($visit->complaint, 50) }}</td>
                        <td>
                            <span class="badge {{ \App\Models\Visit::getStatusBadgeClass($visit->status) }}">
                                {{ $visit->status }}
                            </span>
                        </td>
                        <td>
                            @if($visit->billing)
                                <div class="small fw-semibold">{{ \App\Services\BillingService::formatRupiah((float) $visit->billing->amount) }}</div>
                                <span class="badge {{ \App\Models\Billing::getStatusBadgeClass($visit->billing->status) }}">{{ $visit->billing->status }}</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('visits.ticket', $visit) }}" class="btn btn-sm btn-outline-primary">Tiket</a>
                            @if($visit->billing)
                                <a href="{{ route('billings.receipt', $visit->billing) }}" class="btn btn-sm btn-outline-secondary">Kuitansi</a>
                            @endif
                            @if($visit->status === \App\Models\Visit::STATUS_WAITING)
                                <form method="POST" action="{{ route('visits.cancel', $visit) }}" class="d-inline" onsubmit="return confirm('Batalkan kunjungan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Anda belum memiliki riwayat kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $visits->links() }}</div>
</div>
@endsection
