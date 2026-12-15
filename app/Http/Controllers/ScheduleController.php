<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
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
            ->paginate(10)
            ->withQueryString();

        return view('schedules.index', [
            'schedules' => $schedules,
            'polis' => Poli::orderBy('name')->get(),
            'days' => Schedule::DAYS,
        ]);
    }

    public function create(): View
    {
        return view('schedules.form', [
            'schedule' => new Schedule(),
            'doctors' => Doctor::with('poli')->orderBy('name')->get(),
            'days' => Schedule::DAYS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        Schedule::create($data);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule): View
    {
        return view('schedules.form', [
            'schedule' => $schedule,
            'doctors' => Doctor::with('poli')->orderBy('name')->get(),
            'days' => Schedule::DAYS,
        ]);
    }

    public function update(Request $request, Schedule $schedule): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $schedule->update($data);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        if ($schedule->visits()->exists()) {
            return back()->with('error', 'Jadwal tidak dapat dihapus karena sudah dipakai pada data kunjungan.');
        }

        $schedule->delete();

        return back()->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'doctor_id' => ['required', 'exists:doctors,id'],
            'day' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'quota' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
