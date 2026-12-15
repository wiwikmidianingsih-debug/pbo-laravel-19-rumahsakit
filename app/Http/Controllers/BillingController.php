<?php

namespace App\Http\Controllers;

use App\Exceptions\BillingException;
use App\Interfaces\BillingInterface;
use App\Models\Billing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $billings = Billing::with(['visit.patient', 'visit.doctor', 'visit.poli'])
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('invoice_number', 'like', "%{$keyword}%")
                        ->orWhereHas('visit', fn ($vq) => $vq->where('queue_code', 'like', "%{$keyword}%"))
                        ->orWhereHas('visit.patient', fn ($pq) => $pq->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->payment_method, fn ($query, $method) => $query->where('payment_method', $method))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('billings.index', [
            'billings' => $billings,
            'paymentMethods' => Billing::PAYMENT_METHODS,
            'totalPaid' => (float) Billing::where('status', Billing::STATUS_PAID)->sum('amount'),
            'totalUnpaid' => (float) Billing::where('status', Billing::STATUS_UNPAID)->sum('amount'),
        ]);
    }

    public function edit(Billing $billing, BillingInterface $billingService): View
    {
        $billing->load(['visit.patient', 'visit.doctor', 'visit.poli']);
        $breakdown = $billingService->calculateBreakdown($billing->visit);

        return view('billings.edit', [
            'billing' => $billing,
            'breakdown' => $breakdown,
            'paymentMethods' => Billing::PAYMENT_METHODS,
        ]);
    }

    public function update(Request $request, Billing $billing, BillingInterface $billingService): RedirectResponse
    {
        $data = $request->validate([
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'admin_fee' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:Belum Dibayar,Lunas'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $total = (float) $data['consultation_fee'] + (float) $data['admin_fee'];

            if ($data['status'] === Billing::STATUS_PAID && empty($data['payment_method'])) {
                throw new BillingException('Pilih metode pembayaran terlebih dahulu sebelum menandai tagihan sebagai Lunas.');
            }

            $billing->update([
                'consultation_fee' => $data['consultation_fee'],
                'admin_fee' => $data['admin_fee'],
                'amount' => $total,
                'payment_method' => $data['payment_method'] ?? null,
                'status' => $data['status'],
                'paid_at' => $data['status'] === Billing::STATUS_PAID ? ($billing->paid_at ?? now()) : null,
                'notes' => $data['notes'] ?? null,
            ]);

            return redirect()
                ->route('billings.index')
                ->with('success', "Data administrasi {$billing->invoice_number} berhasil diperbarui.");
        } catch (BillingException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function quickPay(Request $request, Billing $billing, BillingInterface $billingService): RedirectResponse
    {
        $data = $request->validate([
            'payment_method' => ['required', 'string', 'max:30'],
        ]);

        try {
            $billingService->markAsPaid($billing, $data['payment_method'], 'Dilunasi melalui kasir administrasi.');

            return back()->with('success', "Pembayaran {$billing->invoice_number} berhasil diselesaikan.");
        } catch (BillingException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function receipt(Billing $billing, BillingInterface $billingService): View
    {
        $user = auth()->user();
        $billing->load(['visit.patient', 'visit.doctor', 'visit.poli', 'visit.schedule']);
        abort_unless($user->isAdmin() || $billing->visit->patient_id === $user->patient_id, 403, 'Anda tidak berhak mengakses kuitansi ini.');

        $breakdown = $billingService->calculateBreakdown($billing->visit);

        return view('billings.receipt', compact('billing', 'breakdown'));
    }
}
