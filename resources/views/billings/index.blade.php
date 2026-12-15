@extends('layouts.app')

@section('title', 'Administrasi & Pembayaran')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Administrasi &amp; Pembayaran</h3>
        <small class="text-muted">Pengelolaan tagihan dan pembayaran administrasi kunjungan pasien</small>
    </div>
    <div class="d-flex gap-3">
        <div class="card px-3 py-2">
            <small class="text-muted">Total Lunas</small>
            <strong class="text-success">{{ \App\Services\BillingService::formatRupiah($totalPaid) }}</strong>
        </div>
        <div class="card px-3 py-2">
            <small class="text-muted">Belum Dibayar</small>
            <strong class="text-warning">{{ \App\Services\BillingService::formatRupiah($totalUnpaid) }}</strong>
        </div>
    </div>
</div>

<form method="GET" action="{{ route('billings.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Cari No. Invoice / Kode Antrean / Pasien</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="INV-... atau nama pasien...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status Pembayaran</label>
            <select name="status" class="form-select">
                <option value="">Semua Status</option>
                <option value="Belum Dibayar" @selected(request('status') === 'Belum Dibayar')>Belum Dibayar</option>
                <option value="Lunas" @selected(request('status') === 'Lunas')>Lunas</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Metode</label>
            <select name="payment_method" class="form-select">
                <option value="">Semua</option>
                @foreach($paymentMethods as $method)
                    <option value="{{ $method }}" @selected(request('payment_method') === $method)>{{ $method }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Filter</button>
            <a href="{{ route('billings.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Invoice &amp; Antrean</th>
                    <th>Pasien</th>
                    <th>Poli / Dokter</th>
                    <th>Total Tagihan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($billings as $billing)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $billing->invoice_number }}</div>
                            <small class="text-muted">{{ $billing->visit->queue_code ?? '-' }}</small>
                        </td>
                        <td>{{ $billing->visit->patient->name ?? '-' }}</td>
                        <td>
                            <div>{{ $billing->visit->poli->name ?? '-' }}</div>
                            <small class="text-muted">{{ $billing->visit->doctor->name ?? '-' }}</small>
                        </td>
                        <td>
                            <div class="fw-bold">{{ \App\Services\BillingService::formatRupiah((float) $billing->amount) }}</div>
                            <small class="text-muted">{{ $billing->payment_method ?: '-' }}</small>
                        </td>
                        <td>
                            <span class="badge {{ \App\Models\Billing::getStatusBadgeClass($billing->status) }}">
                                {{ $billing->status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            @if($billing->status === \App\Models\Billing::STATUS_UNPAID)
                                <form method="POST" action="{{ route('billings.pay', $billing) }}" class="d-inline-flex gap-1 align-items-center">
                                    @csrf
                                    <select name="payment_method" class="form-select form-select-sm" style="width: auto;">
                                        @foreach($paymentMethods as $method)
                                            <option value="{{ $method }}">{{ $method }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-success">Lunasi</button>
                                </form>
                            @endif
                            <a href="{{ route('billings.receipt', $billing) }}" class="btn btn-sm btn-outline-secondary">Kuitansi</a>
                            <a href="{{ route('billings.edit', $billing) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data administrasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $billings->links() }}</div>
</div>
@endsection
