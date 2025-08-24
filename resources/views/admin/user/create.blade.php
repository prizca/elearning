@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Pengguna</h4>

        <form action="{{ route('admin.user.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" class="form-control rounded-3" required value="{{ old('username') }}">
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control rounded-3" required value="{{ old('nama') }}">
                </div>

                <div class="col-md-6">
                    <label for="level" class="form-label">Level</label>
                    <select name="level" class="form-select rounded-3" required>
                        <option value="">-- Pilih Level --</option>
                        <option value="admin" {{ old('level') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="guru" {{ old('level') == 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="siswa" {{ old('level') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                        <option value="ortu" {{ old('level') == 'ortu' ? 'selected' : '' }}>Ortu</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="nis" class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control rounded-3" value="{{ old('nis') }}">
                </div>

                <div class="col-md-6">
                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control rounded-3" value="{{ old('tanggal_lahir') }}">
                </div>

                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control rounded-3" rows="3">{{ old('alamat') }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control rounded-3" value="{{ old('kelas') }}">
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
