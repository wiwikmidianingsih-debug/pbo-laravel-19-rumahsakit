@extends('layouts.app')

@section('title', $account->exists ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')

@section('content')
<h3 class="fw-bold mb-3">{{ $account->exists ? 'Edit' : 'Tambah' }} Akun Pengguna</h3>

<div class="card p-4">
    <form method="POST" action="{{ $account->exists ? route('users.update', $account) : route('users.store') }}">
        @csrf
        @if($account->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Pengguna</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $account->name) }}" required maxlength="120">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Email Login</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $account->email) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hak Akses (Role)</label>
                <select name="role" class="form-select" required>
                    <option value="pasien" @selected(old('role', $account->role) === 'pasien')>Pasien</option>
                    <option value="admin" @selected(old('role', $account->role) === 'admin')>Admin / Petugas RS</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Hubungkan ke Data Pasien (jika role Pasien)</label>
                <select name="patient_id" class="form-select">
                    <option value="">-- Tidak dihubungkan --</option>
                    @foreach($patients as $patient)
                        <option value="{{ $patient->id }}" @selected((string) old('patient_id', $account->patient_id) === (string) $patient->id)>
                            {{ $patient->name }} ({{ $patient->nik }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">
                    Password {{ $account->exists ? '(kosongkan jika tidak diubah)' : '' }}
                </label>
                <input type="text" name="password" class="form-control" placeholder="Bebas angka, huruf, atau simbol (min. 4)" {{ $account->exists ? '' : 'required' }} minlength="4">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="text" name="password_confirmation" class="form-control" placeholder="Ketik ulang password" {{ $account->exists ? '' : 'required' }} minlength="4">
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Akun</button>
            <a class="btn btn-outline-secondary" href="{{ route('users.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
