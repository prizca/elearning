@extends('layouts.app')

@section('title', 'Tambah Tahun Akademik')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Tahun Akademik</h4>

        <form action="{{ route('admin.tahunakademik.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun Akademik</label>
                    <input type="text" name="tahun" id="tahun" class="form-control rounded-3" required value="{{ old('tahun') }}" placeholder="Contoh: 2025/2026">
                </div>

                <div class="col-md-6">
                    <label for="semester" class="form-label">Semester</label>
                    <select name="semester" id="semester" class="form-select rounded-3" required>
                        <option value="">-- Pilih Semester --</option>
                        <option value="ganjil" {{ old('semester') == 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ old('semester') == 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div class="col-12">
                    <div class="form-check mt-3">
                        <input type="checkbox" name="aktif" class="form-check-input" id="aktif" {{ old('aktif') ? 'checked' : '' }}>
                        <label class="form-check-label" for="aktif">Aktifkan Tahun Akademik Ini</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.tahunakademik.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
