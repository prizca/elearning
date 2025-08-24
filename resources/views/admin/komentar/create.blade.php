@extends('layouts.app')

@section('title', 'Tambah Komentar')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Komentar</h4>

        <form action="{{ route('admin.komentar.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="user_id" class="form-label">User</label>
                    <select name="user_id" id="user_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih User --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="materi_id" class="form-label">Materi</label>
                    <select name="materi_id" id="materi_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Materi --</option>
                        @foreach($materis as $materi)
                            <option value="{{ $materi->id }}">{{ $materi->judul }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label for="komentar" class="form-label">Komentar</label>
                    <textarea name="komentar" id="komentar" class="form-control rounded-3" rows="4" required></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.komentar.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
