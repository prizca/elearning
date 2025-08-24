@extends('layouts.app')

@section('title', 'Tambah Soal')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Soal</h4>

        <form action="{{ route('admin.soal.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="pertanyaan" class="form-label">Pertanyaan</label>
                <textarea name="pertanyaan" id="pertanyaan" class="form-control rounded-3" rows="5" placeholder="Masukkan pertanyaan..." required>{{ old('pertanyaan') }}</textarea>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.soal.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
