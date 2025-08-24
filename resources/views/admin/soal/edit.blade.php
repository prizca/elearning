@extends('layouts.app')

@section('title', 'Edit Soal')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Soal</h4>

        <form action="{{ route('admin.soal.update', $soal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="pertanyaan" class="form-label">Pertanyaan</label>
                <textarea 
                    name="pertanyaan" 
                    id="pertanyaan" 
                    class="form-control rounded-3" 
                    rows="5" 
                    required 
                    placeholder="Masukkan pertanyaan lengkap...">{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <a href="{{ route('admin.soal.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
