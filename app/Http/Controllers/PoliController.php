<?php

namespace App\Http\Controllers;

use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(Request $request): View
    {
        $polis = Poli::withCount('doctors')
            ->when($request->q, function ($query, $keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('code', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('polis.index', compact('polis'));
    }

    public function create(): View
    {
        return view('polis.form', ['poli' => new Poli()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());
        $data['code'] = strtoupper($data['code']);
        Poli::create($data);

        return redirect()->route('polis.index')
            ->with('success', 'Data poliklinik berhasil ditambahkan.');
    }

    public function edit(Poli $poli): View
    {
        return view('polis.form', compact('poli'));
    }

    public function update(Request $request, Poli $poli): RedirectResponse
    {
        $data = $request->validate($this->rules($poli));
        $data['code'] = strtoupper($data['code']);
        $poli->update($data);

        return redirect()->route('polis.index')
            ->with('success', 'Data poliklinik berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        if ($poli->doctors()->exists()) {
            return back()->with('error', 'Poliklinik masih digunakan oleh data dokter.');
        }

        $poli->delete();

        return back()->with('success', 'Data poliklinik berhasil dihapus.');
    }

    private function rules(?Poli $poli = null): array
    {
        $id = $poli?->id ?? 'NULL';

        return [
            'code' => ['required', 'string', 'max:20', "unique:polis,code,{$id},id"],
            'name' => ['required', 'string', 'max:100', "unique:polis,name,{$id},id"],
            'location_room' => ['nullable', 'string', 'max:100'],
            'base_fee' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
