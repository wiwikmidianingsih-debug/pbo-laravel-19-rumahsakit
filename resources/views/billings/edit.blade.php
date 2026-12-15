@extends('layouts.app')

@section('title', 'Edit Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Kelola Tagihan Administrasi</h3>
        <small class="text-muted">Invoice: <strong>{{ $billing->invoice_number }}</strong></small>
    </div>
    <a href="{{ route('billings.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3">Rincian Tagihan Layanan</h5>
            <dl class="row small mb-0">
                <dt class="col-5 text-muted">Pasien</dt>
                <dd class="col-7 fw-semibold">{{ $billing->visit->patient->name }}</dd>
                <dt class="col-5 text-muted">Peran Tenaga Medis</dt>
                <dd class="col-7">{{ $breakdown['staff_role'] }}</dd>
                <dt class="col-5 text-muted">Tarif Dasar Poli</dt>
                <dd class="col-7">{{ \App\Services\BillingService::formatRupiah($breakdown['poli_base_fee']) }}</dd>
                <dt class="col-5 text-muted">Jasa Medis (Polimorfik)</dt>
                <dd class="col-7">{{ \App\Services\BillingService::formatRupiah($breakdown['staff_fee']) }}</dd>
                <dt class="col-5 text-muted">Biaya Admin</dt>
                <dd class="col-7">{{ \App\Services\BillingService::formatRupiah($breakdown['admin_fee']) }}</dd>
                <dt class="col-5 text-muted border-top pt-2">Total Rekomendasi</dt>
                <dd class="col-7 fw-bold text-success border-top pt-2">{{ \App\Services\BillingService::formatRupiah($breakdown['total']) }}</dd>
            </dl>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4">
            <form method="POST" action="{{ route('billings.update', $billing) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Biaya Konsultasi &amp; Poli (Rp)</label>
                        <input type="number" step="1000" min="0" name="consultation_fee" class="form-control" value="{{ old('consultation_fee', $billing->consultation_fee) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Biaya Administrasi (Rp)</label>
                        <input type="number" step="1000" min="0" name="admin_fee" class="form-control" value="{{ old('admin_fee', $billing->admin_fee) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select">
                            <option value="">-- Pilih Metode --</option>
                            @foreach($paymentMethods as $method)
                                <option value="{{ $method }}" @selected(old('payment_method', $billing->payment_method) === $method)>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status Pembayaran</label>
                        <select name="status" class="form-select" required>
                            <option value="Belum Dibayar" @selected(old('status', $billing->status) === 'Belum Dibayar')>Belum Dibayar</option>
                            <option value="Lunas" @selected(old('status', $billing->status) === 'Lunas')>Lunas</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Catatan Kasir</label>
                        <textarea name="notes" rows="2" class="form-control">{{ old('notes', $billing->notes) }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary">Simpan Pembayaran</button>
                    <a href="{{ route('billings.receipt', $billing) }}" class="btn btn-outline-secondary">Lihat Kuitansi</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
