<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Poli;
use App\Models\Visit;
use App\Services\StaffDirectoryService;
use App\Services\VisitService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(VisitService $visitService, StaffDirectoryService $staffDirectory): View
    {
        $user = auth()->user();
        $today = date('Y-m-d');

        if ($user->isAdmin()) {
            $poliStats = Poli::withCount([
                'visits as total_visits',
                'visits as today_visits' => fn ($q) => $q->whereDate('visit_date', $today)->where('status', '!=', Visit::STATUS_CANCELLED),
            ])->orderBy('name')->get();

            return view('dashboard', [
                'isAdmin' => true,
                'patientCount' => Patient::count(),
                'doctorCount' => Doctor::count(),
                'poliCount' => Poli::count(),
                'visitCount' => Visit::count(),
                'todayVisitCount' => Visit::whereDate('visit_date', $today)->where('status', '!=', Visit::STATUS_CANCELLED)->count(),
                'paidRevenue' => (float) Billing::where('status', Billing::STATUS_PAID)->sum('amount'),
                'unpaidCount' => Billing::where('status', Billing::STATUS_UNPAID)->count(),
                'recentVisits' => Visit::with(['patient', 'doctor', 'poli', 'billing'])->latest()->take(8)->get(),
                'queueBoard' => $visitService->getQueueBoard($today),
                'poliStats' => $poliStats,
                'staffProfiles' => $staffDirectory->buildMedicalStaffProfiles(),
            ]);
        }

        $patient = $user->patient;
        $myVisits = $patient
            ? Visit::with(['doctor', 'poli', 'schedule', 'billing'])
                ->where('patient_id', $patient->id)
                ->latest()
                ->take(8)
                ->get()
            : collect();

        $activeVisit = $myVisits->first(fn ($v) => in_array($v->status, [Visit::STATUS_WAITING, Visit::STATUS_EXAMINED], true));
        $unpaidBillings = $myVisits->filter(fn ($v) => $v->billing && $v->billing->status === Billing::STATUS_UNPAID)->count();

        return view('dashboard', [
            'isAdmin' => false,
            'patient' => $patient,
            'myVisits' => $myVisits,
            'activeVisit' => $activeVisit,
            'totalMyVisits' => $patient ? Visit::where('patient_id', $patient->id)->count() : 0,
            'unpaidBillings' => $unpaidBillings,
            'queueBoard' => $visitService->getQueueBoard($today),
        ]);
    }

    public function report(Request $request): View
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $poliId = $request->input('poli_id');
        $status = $request->input('status');

        $visits = Visit::with(['patient', 'doctor', 'poli', 'billing'])
            ->when($startDate, fn ($q) => $q->whereDate('visit_date', '>=', $startDate))
            ->when($endDate, fn ($q) => $q->whereDate('visit_date', '<=', $endDate))
            ->when($poliId, fn ($q) => $q->where('poli_id', $poliId))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('visit_date')
            ->latest('id')
            ->get();

        $summary = [
            'totalVisits' => $visits->count(),
            'completedVisits' => $visits->where('status', Visit::STATUS_DONE)->count(),
            'waitingVisits' => $visits->whereIn('status', [Visit::STATUS_WAITING, Visit::STATUS_EXAMINED])->count(),
            'cancelledVisits' => $visits->where('status', Visit::STATUS_CANCELLED)->count(),
            'paidAmount' => (float) $visits->sum(fn ($v) => $v->billing?->status === Billing::STATUS_PAID ? (float) $v->billing->amount : 0),
            'unpaidAmount' => (float) $visits->sum(fn ($v) => $v->billing?->status === Billing::STATUS_UNPAID ? (float) $v->billing->amount : 0),
        ];

        return view('reports.index', [
            'visits' => $visits,
            'summary' => $summary,
            'polis' => Poli::orderBy('name')->get(),
            'statuses' => Visit::STATUSES,
        ]);
    }
}
