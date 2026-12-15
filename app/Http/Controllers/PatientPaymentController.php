<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use Illuminate\Http\Request;

class PatientPaymentController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $billings = Billing::with(['visit.poli', 'visit.doctor', 'visit.patient'])
            ->whereHas('visit', function ($query) use ($user) {
                if (!empty($user->patient_id)) {
                    $query->where('patient_id', $user->patient_id);
                }
            })
            ->latest()
            ->get();

        return view('payments.index', compact('billings'));
    }

    public function pay(Request $request, Billing $billing)
    {
        $user = auth()->user();

        if (!empty($user->patient_id) && $billing->visit?->patient_id !== $user->patient_id) {
            abort(403);
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'in:Transfer,Tunai'],
        ]);

        if ($billing->status === 'Lunas') {
            return back()->with('success', 'Tagihan ini sudah berstatus Lunas.');
        }

        $billing->update([
            'payment_method' => $validated['payment_method'],
            'status' => 'Lunas',
            'paid_at' => now(),
        ]);

        return back()->with('success', 'Pembayaran via ' . $validated['payment_method'] . ' berhasil dicatat dan status tagihan menjadi Lunas.');
    }
}