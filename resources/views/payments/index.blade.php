@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Pembayaran Tagihan Kunjungan</h3>
        <p class="text-muted mb-0">Pilih metode pembayaran Transfer atau Tunai dan pantau status pelunasan tagihan Anda.</p>
    </div>
    <a href="{{ route('my-visits') }}" class="btn btn-outline-primary btn-sm">Kunjungan Saya</a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Poli & Dokter</th>
                        <th>Tanggal</th>
                        <th>Total Tagihan</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="text-end">Aksi Bayar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($billings as $billing)
                        <tr>
                            <td class="fw-semibold">{{ $billing->invoice_number }}</td>
                            <td>
                                {{ $billing->visit->poli->name ?? '-' }}<br>
                                <small class="text-muted">{{ $billing->visit->doctor->name ?? '-' }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($billing->visit->visit_date)->format('d/m/Y') }}</td>
                            <td class="fw-semibold">Rp {{ number_format($billing->amount, 0, ',', '.') }}</td>
                            <td>{{ $billing->payment_method ?? '-' }}</td>
                            <td>
                                @if($billing->status === 'Lunas')
                                    <span class="badge bg-success">Lunas</span>
                                    @if($billing->paid_at)
                                        <div class="small text-muted">{{ \Carbon\Carbon::parse($billing->paid_at)->format('d/m/Y H:i') }}</div>
                                    @endif
                                @else
                                    <span class="badge bg-warning text-dark">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if($billing->status !== 'Lunas')
                                    <form action="{{ route('payments.pay', $billing->id) }}" method="POST" class="d-inline-flex gap-1 justify-content-end">
                                        @csrf
                                        <select name="payment_method" class="form-select form-select-sm w-auto" required>
                                            <option value="">Pilih Metode</option>
                                            <option value="Transfer" {{ $billing->payment_method === 'Transfer' ? 'selected' : '' }}>Transfer</option>
                                            <option value="Tunai" {{ $billing->payment_method === 'Tunai' ? 'selected' : '' }}>Tunai</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Bayar</button>
                                    </form>
                                @else
                                    <span class="text-success small fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Terbayar</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data tagihan kunjungan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection