@extends('layouts.app')

@section('title', 'Tambah Jawaban')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Jawaban</h4>

        <form action="{{ route('admin.jawaban.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="soal_id" class="form-label">Soal</label>
                    <select name="soal_id" id="soal_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Soal --</option>
                        @foreach($soals as $soal)
                            <option value="{{ $soal->id }}">{{ Str::limit($soal->pertanyaan, 60) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12">
                    <label for="kunci_jawaban" class="form-label">Kunci Jawaban</label>
                    <input type="text" name="kunci_jawaban" id="kunci_jawaban" class="form-control rounded-3" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.jawaban.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
