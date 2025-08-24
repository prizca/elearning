@extends('layouts.app')

@section('title', 'Edit Nilai')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Nilai</h4>

        <form action="{{ route('admin.nilai.update', $nilai->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="siswa_id" class="form-label">Nama Siswa</label>
                    <select name="siswa_id" id="siswa_id" class="form-select rounded-3" required>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ $nilai->siswa_id == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="tugas_id" class="form-label">Judul Tugas</label>
                    <select name="tugas_id" id="tugas_id" class="form-select rounded-3" required>
                        @foreach($tugas as $t)
                            <option value="{{ $t->id }}" {{ $nilai->tugas_id == $t->id ? 'selected' : '' }}>
                                {{ $t->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="angka" class="form-label">Nilai</label>
                    <input type="number" name="angka" id="angka" class="form-control rounded-3" value="{{ $nilai->angka }}" required min="0" max="100" placeholder="0 - 100">
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.nilai.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
