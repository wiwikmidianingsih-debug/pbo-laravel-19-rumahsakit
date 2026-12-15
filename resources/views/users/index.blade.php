@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Kelola Akun Pengguna</h3>
        <small class="text-muted">Buat dan kelola akun Admin/Petugas maupun akun portal Pasien dengan password fleksibel</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Tambah Akun Pengguna
    </a>
</div>

<form method="GET" action="{{ route('users.index') }}" class="card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small fw-semibold">Cari Nama atau Email</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama atau email...">
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Peran (Role)</label>
            <select name="role" class="form-select">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin / Petugas</option>
                <option value="pasien" @selected(request('role') === 'pasien')>Pasien</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" type="submit">Cari</button>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Data Pasien Terhubung</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $account)
                    <tr>
                        <td class="fw-semibold">{{ $account->name }}</td>
                        <td>{{ $account->email }}</td>
                        <td>
                            <span class="badge {{ $account->role === 'admin' ? 'bg-success-subtle text-success-emphasis border border-success-subtle' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                {{ strtoupper($account->role) }}
                            </span>
                        </td>
                        <td>{{ $account->patient ? $account->patient->name . ' (' . $account->patient->nik . ')' : '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('users.edit', $account) }}" class="btn btn-sm btn-outline-primary">Edit / Reset Password</a>
                            @if($account->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $account) }}" class="d-inline" onsubmit="return confirm('Hapus akun pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun pengguna.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
