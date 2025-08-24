@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold mb-3">Edit Pengguna</h4>
            <p class="text-muted">Perbarui data pengguna sesuai kebutuhan.</p>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.user.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control rounded-3" value="{{ old('username', $user->username) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                        <input type="password" name="password" class="form-control rounded-3">
                    </div>

                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">Nama</label>
                        <input type="text" name="nama" class="form-control rounded-3" value="{{ old('nama', $user->nama) }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="level" class="form-label fw-semibold">Level</label>
                        <select name="level" class="form-select rounded-3" required>
                            <option value="admin" {{ $user->level == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="guru" {{ $user->level == 'guru' ? 'selected' : '' }}>Guru</option>
                            <option value="siswa" {{ $user->level == 'siswa' ? 'selected' : '' }}>Siswa</option>
                            <option value="ortu" {{ $user->level == 'ortu' ? 'selected' : '' }}>Ortu</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="nis" class="form-label fw-semibold">NIS</label>
                        <input type="text" name="nis" class="form-control rounded-3" value="{{ old('nis', $user->nis) }}">
                    </div>

                    <div class="col-md-6">
                        <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control rounded-3" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}">
                    </div>

                    <div class="col-12">
                        <label for="alamat" class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control rounded-3" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="kelas" class="form-label fw-semibold">Kelas</label>
                        <input type="text" name="kelas" class="form-control rounded-3" value="{{ old('kelas', $user->kelas) }}">
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.user.index') }}" class="btn btn-secondary rounded-pill px-4">
                        <i class="fas fa-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
