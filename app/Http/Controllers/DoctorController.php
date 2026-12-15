<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $doctors = Doctor::with('poli')
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('specialization', 'like', "%{$keyword}%")
                        ->orWhere('sip', 'like', "%{$keyword}%");
                });
            })
            ->when($request->poli_id, fn ($query, $poliId) => $query->where('poli_id', $poliId))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('doctors.index', [
            'doctors' => $doctors,
            'polis' => Poli::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('doctors.form', [
            'doctor' => new Doctor(),
            'polis' => Poli::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        Doctor::create($data);

        return redirect()->route('doctors.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Doctor $doctor): View
    {
        return view('doctors.form', [
            'doctor' => $doctor,
            'polis' => Poli::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $data = $request->validate($this->rules($doctor));
        $doctor->update($data);

        return redirect()->route('doctors.index')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        if ($doctor->visits()->exists()) {
            return back()->with('error', 'Dokter tidak dapat dihapus karena memiliki riwayat kunjungan.');
        }

        $doctor->delete();

        return back()->with('success', 'Data dokter berhasil dihapus.');
    }

    private function rules(?Doctor $doctor = null): array
    {
        $id = $doctor?->id ?? 'NULL';

        return [
            'poli_id' => ['required', 'exists:polis,id'],
            'name' => ['required', 'string', 'max:120'],
            'specialization' => ['required', 'string', 'max:120'],
            'staff_type' => ['required', 'in:specialist,general'],
            'consultation_fee' => ['required', 'numeric', 'min:0'],
            'phone' => ['required', 'string', 'max:20'],
            'sip' => ['required', 'string', 'max:50', "unique:doctors,sip,{$id},id"],
        ];
    }
}
