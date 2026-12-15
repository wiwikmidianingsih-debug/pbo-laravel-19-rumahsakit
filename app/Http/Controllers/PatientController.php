<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $patients = Patient::withCount('visits')
            ->when($request->q, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('name', 'like', "%{$keyword}%")
                        ->orWhere('nik', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                });
            })
            ->when($request->gender, fn ($query, $gender) => $query->where('gender', $gender))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create(): View
    {
        return view('patients.form', ['patient' => new Patient()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = $this->rules();

        if ($request->boolean('create_account')) {
            $rules['email'] = ['required', 'email', 'max:255', 'unique:users,email'];
            $rules['password'] = ['required', 'string', 'min:4'];
        }

        $data = $request->validate($rules);

        DB::transaction(function () use ($data, $request) {
            $patient = Patient::create([
                'nik' => $data['nik'],
                'name' => $data['name'],
                'gender' => $data['gender'],
                'birth_date' => $data['birth_date'],
                'phone' => $data['phone'],
                'address' => $data['address'],
            ]);

            if ($request->boolean('create_account')) {
                User::create([
                    'name' => $patient->name,
                    'email' => $data['email'],
                    'password' => Hash::make($data['password']),
                    'role' => 'pasien',
                    'patient_id' => $patient->id,
                ]);
            }
        });

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit(Patient $patient): View
    {
        return view('patients.form', compact('patient'));
    }

    public function update(Request $request, Patient $patient): RedirectResponse
    {
        $data = $request->validate($this->rules($patient));
        $patient->update($data);

        return redirect()->route('patients.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        if ($patient->visits()->exists()) {
            return back()->with('error', 'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
        }

        $patient->delete();

        return back()->with('success', 'Data pasien berhasil dihapus.');
    }

    private function rules(?Patient $patient = null): array
    {
        $id = $patient?->id ?? 'NULL';

        return [
            'nik' => ['required', 'string', 'max:20', "unique:patients,nik,{$id},id"],
            'name' => ['required', 'string', 'max:120'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
        ];
    }
}
