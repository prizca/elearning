@extends('layouts.app')

@section('title', 'Tambah Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Mata Pelajaran</h4>

        <form action="{{ route('admin.matapelajaran.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_pelajaran" class="form-label">Nama Pelajaran</label>
                    <input type="text" name="nama_pelajaran" id="nama_pelajaran" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="kelas" class="form-label">Kelas</label>
                    <input type="text" name="kelas" id="kelas" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="guru_id" class="form-label">Guru Pengampu</label>
                    <select name="guru_id" id="guru_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Guru --</option>
                        @foreach($gurus as $guru)
                            <option value="{{ $guru->id }}">{{ $guru->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.matapelajaran.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
