<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Schedule;
use App\Models\Visit;
use App\Services\StaffDirectoryService;
use App\Services\VisitService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function home(VisitService $visitService): View
    {
        $today = date('Y-m-d');
        $todayDay = Schedule::dayNameFromDate($today);

        return view('frontend.home', [
            'doctors' => Doctor::with('poli')->latest()->take(4)->get(),
            'polis' => Poli::withCount('doctors')->orderBy('name')->take(6)->get(),
            'schedules' => Schedule::with('doctor.poli')
                ->orderByRaw('CASE WHEN day = ? THEN 0 ELSE 1 END', [$todayDay])
                ->orderBy('start_time')
                ->take(6)
                ->get(),
            'queueBoard' => $visitService->getQueueBoard($today),
            'stats' => [
                'poliCount' => Poli::count(),
                'doctorCount' => Doctor::count(),
                'todayVisitCount' => Visit::whereDate('visit_date', $today)->where('status', '!=', Visit::STATUS_CANCELLED)->count(),
            ],
        ]);
    }

    public function profile(StaffDirectoryService $staffDirectory): View
    {
        return view('frontend.profile', [
            'staffProfiles' => $staffDirectory->buildMedicalStaffProfiles(),
            'poliCount' => Poli::count(),
            'doctorCount' => Doctor::count(),
        ]);
    }

    public function doctors(Request $request): View
    {
        $doctors = Doctor::with(['poli', 'schedules'])
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('specialization', 'like', "%{$keyword}%")
                        ->orWhere('sip', 'like', "%{$keyword}%");
                });
            })
            ->when($request->poli_id, fn ($query, $poliId) => $query->where('poli_id', $poliId))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.doctors', [
            'doctors' => $doctors,
            'polis' => Poli::orderBy('name')->get(),
        ]);
    }

    public function polis(Request $request): View
    {
        $polis = Poli::withCount('doctors')
            ->when($request->q, function ($query, $keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('code', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.polis', compact('polis'));
    }

    public function schedules(Request $request): View
    {
        $schedules = Schedule::with('doctor.poli')
            ->when($request->day, fn ($query, $day) => $query->where('day', $day))
            ->when($request->poli_id, function ($query, $poliId) {
                $query->whereHas('doctor', fn ($doctorQuery) => $doctorQuery->where('poli_id', $poliId));
            })
            ->when($request->q, function ($query, $keyword) {
                $query->whereHas('doctor', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$keyword}%"));
            })
            ->orderByRaw("CASE day WHEN 'Senin' THEN 1 WHEN 'Selasa' THEN 2 WHEN 'Rabu' THEN 3 WHEN 'Kamis' THEN 4 WHEN 'Jumat' THEN 5 WHEN 'Sabtu' THEN 6 ELSE 7 END")
            ->orderBy('start_time')
            ->paginate(12)
            ->withQueryString();

        return view('frontend.schedules', [
            'schedules' => $schedules,
            'polis' => Poli::orderBy('name')->get(),
            'days' => Schedule::DAYS,
        ]);
    }

    public function queueBoard(Request $request, VisitService $visitService): View
    {
        $date = $request->input('date', date('Y-m-d'));
        $poliId = $request->filled('poli_id') ? (int) $request->input('poli_id') : null;
        $trackedVisit = null;

        if ($request->filled('code')) {
            $trackedVisit = Visit::with(['patient', 'doctor', 'poli', 'schedule', 'billing'])
                ->where('queue_code', trim($request->input('code')))
                ->first();
        }

        return view('frontend.queue', [
            'date' => $date,
            'polis' => Poli::orderBy('name')->get(),
            'queueBoard' => $visitService->getQueueBoard($date, $poliId),
            'trackedVisit' => $trackedVisit,
        ]);
    }
}
