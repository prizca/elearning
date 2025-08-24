@extends('layouts.app')

@section('title', 'Edit Tahun Akademik')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Tahun Akademik</h4>

        <form action="{{ route('admin.tahunakademik.update', $tahunakademik->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="tahun" class="form-label">Tahun</label>
                    <input type="text" name="tahun" class="form-control rounded-3" required value="{{ old('tahun', $tahunakademik->tahun) }}">
                </div>

                <div class="col-md-6">
                    <label for="semester" class="form-label">Semester</label>
                    <select name="semester" class="form-select rounded-3" required>
                        <option value="ganjil" {{ $tahunakademik->semester === 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="genap" {{ $tahunakademik->semester === 'genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>

                <div class="col-12 mt-2">
                    <div class="form-check">
                        <input type="checkbox" name="aktif" class="form-check-input" id="aktif" {{ $tahunakademik->aktif ? 'checked' : '' }}>
                        <label class="form-check-label" for="aktif">Aktifkan Tahun Akademik Ini</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.tahunakademik.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
