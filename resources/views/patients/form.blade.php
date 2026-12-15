@extends('layouts.app')

@section('title', $patient->exists ? 'Edit Pasien' : 'Tambah Pasien')

@section('content')
<h3 class="fw-bold mb-3">{{ $patient->exists ? 'Edit' : 'Tambah' }} Data Pasien</h3>

<div class="card p-4">
    <form method="POST" action="{{ $patient->exists ? route('patients.update', $patient) : route('patients.store') }}">
        @csrf
        @if($patient->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">NIK</label>
                <input name="nik" class="form-control" value="{{ old('nik', $patient->nik) }}" required maxlength="20">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input name="name" class="form-control" value="{{ old('name', $patient->name) }}" required maxlength="120">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Jenis Kelamin</label>
                <select name="gender" class="form-select" required>
                    <option value="L" @selected(old('gender', $patient->gender) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender', $patient->gender) === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="form-control" max="{{ date('Y-m-d') }}" value="{{ old('birth_date', $patient->birth_date?->format('Y-m-d')) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Telepon</label>
                <input name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required maxlength="20">
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Alamat Lengkap</label>
                <textarea name="address" rows="3" class="form-control" required>{{ old('address', $patient->address) }}</textarea>
            </div>
            @if(!$patient->exists)
                <div class="col-12 pt-2 border-top">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="create_account" value="1" id="createAccount" @checked(old('create_account')) onchange="document.getElementById('accountFields').classList.toggle('d-none', !this.checked)">
                        <label class="form-check-label fw-semibold" for="createAccount">
                            Sekaligus buatkan akun login portal pasien
                        </label>
                    </div>
                    <div id="accountFields" class="row g-3 {{ old('create_account') ? '' : 'd-none' }}">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Email Login Pasien</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="pasien@email.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Password Akun (Angka/Huruf/Simbol min. 4)</label>
                            <input type="text" name="password" class="form-control" placeholder="Contoh: 123456 atau sandi bebas">
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-primary">Simpan Data</button>
            <a class="btn btn-outline-secondary" href="{{ route('patients.index') }}">Kembali</a>
        </div>
    </form>
</div>
@endsection
