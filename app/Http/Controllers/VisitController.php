<?php

namespace App\Http\Controllers;

use App\Exceptions\ScheduleUnavailableException;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\Visit;
use App\Services\BillingService;
use App\Services\VisitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        $visits = Visit::with(['patient', 'doctor', 'poli', 'schedule', 'billing'])
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('queue_code', 'like', "%{$keyword}%")
                        ->orWhereHas('patient', fn ($pq) => $pq->where('name', 'like', "%{$keyword}%")->orWhere('nik', 'like', "%{$keyword}%"))
                        ->orWhereHas('doctor', fn ($dq) => $dq->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->poli_id, fn ($query, $poliId) => $query->where('poli_id', $poliId))
            ->when($request->date, fn ($query, $date) => $query->whereDate('visit_date', $date))
            ->latest('visit_date')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('visits.index', [
            'visits' => $visits,
            'polis' => Poli::orderBy('name')->get(),
            'statuses' => Visit::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $schedules = Schedule::with(['doctor.poli'])
            ->orderByRaw("CASE day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->get();

        return view('visits.create', [
            'patients' => Patient::orderBy('name')->get(),
            'schedules' => $schedules,
            'selectedScheduleId' => $request->integer('schedule_id') ?: null,
            'adminFee' => BillingService::DEFAULT_ADMIN_FEE,
        ]);
    }

    public function store(Request $request, VisitService $visitService): RedirectResponse
    {
        $user = auth()->user();

        $rules = [
            'schedule_id' => ['required', 'exists:schedules,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'complaint' => ['required', 'string', 'max:1000'],
        ];

        if ($user->isAdmin()) {
            $rules['patient_id'] = ['required', 'exists:patients,id'];
        }

        $data = $request->validate($rules);

        if (!$user->isAdmin()) {
            abort_unless($user->patient_id !== null, 403, 'Akun pasien Anda belum terhubung dengan data rekam pasien.');
            $data['patient_id'] = $user->patient_id;
        }

        try {
            $visit = $visitService->register($data);

            return redirect()
                ->route('visits.ticket', $visit)
                ->with('success', "Pendaftaran berhasil! Kode Antrean Anda: {$visit->queue_code}.");
        } catch (ScheduleUnavailableException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function edit(Visit $visit): View
    {
        $visit->load(['patient', 'doctor', 'poli', 'schedule', 'billing']);

        return view('visits.edit', [
            'visit' => $visit,
            'statuses' => Visit::STATUSES,
        ]);
    }

    public function update(Request $request, Visit $visit, VisitService $visitService): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Menunggu,Diperiksa,Selesai,Dibatalkan'],
            'diagnosis' => ['nullable', 'string', 'max:1000'],
        ]);

        $visitService->updateVisitStatus($visit, $data['status'], $data['diagnosis'] ?? null);

        return redirect()
            ->route('visits.index')
            ->with('success', 'Status kunjungan dan catatan pemeriksaan berhasil diperbarui.');
    }

    public function cancel(Visit $visit, VisitService $visitService): RedirectResponse
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $visit->patient_id === $user->patient_id, 403);

        if ($visit->status !== Visit::STATUS_WAITING) {
            return back()->with('error', 'Hanya kunjungan berstatus Menunggu yang dapat dibatalkan.');
        }

        $visitService->updateVisitStatus($visit, Visit::STATUS_CANCELLED, 'Dibatalkan oleh pengguna.');

        return back()->with('success', "Kunjungan {$visit->queue_code} berhasil dibatalkan.");
    }

    public function destroy(Visit $visit): RedirectResponse
    {
        $visit->delete();

        return back()->with('success', 'Data kunjungan berhasil dihapus.');
    }

    public function myVisits(): View
    {
        $patient = auth()->user()->patient;
        abort_unless($patient, 403, 'Akun belum terhubung dengan data pasien.');

        $visits = Visit::with(['doctor', 'poli', 'schedule', 'billing'])
            ->where('patient_id', $patient->id)
            ->latest('visit_date')
            ->latest('id')
            ->paginate(10);

        return view('visits.mine', compact('visits', 'patient'));
    }

    public function ticket(Visit $visit): View
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $visit->patient_id === $user->patient_id, 403, 'Anda tidak berhak melihat kartu antrean ini.');

        $visit->load(['patient', 'doctor', 'poli', 'schedule', 'billing']);

        return view('visits.ticket', compact('visit'));
    }
}
