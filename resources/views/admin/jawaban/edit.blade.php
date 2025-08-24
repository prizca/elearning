@extends('layouts.app')

@section('title', 'Edit Jawaban')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Jawaban</h4>

        <form action="{{ route('admin.jawaban.update', $jawaban->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-12">
                    <label for="soal_id" class="form-label">Soal</label>
                    <select name="soal_id" id="soal_id" class="form-select rounded-3" required>
                        @foreach($soals as $soal)
                            <option value="{{ $soal->id }}" {{ $jawaban->soal_id == $soal->id ? 'selected' : '' }}>
                                {{ Str::limit($soal->pertanyaan, 60) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12">
                    <label for="kunci_jawaban" class="form-label">Kunci Jawaban</label>
                    <input type="text" name="kunci_jawaban" id="kunci_jawaban" class="form-control rounded-3" value="{{ $jawaban->kunci_jawaban }}" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.jawaban.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
