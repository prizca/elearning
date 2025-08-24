@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Tugas</h4>

        <form action="{{ route('admin.tugas.update', $tugas->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="judul" class="form-label">Judul</label>
                    <input type="text" name="judul" id="judul" class="form-control rounded-3" value="{{ $tugas->judul }}" required>
                </div>

                <div class="col-md-6">
                    <label for="tipe" class="form-label">Tipe</label>
                    <select name="tipe" id="tipe" class="form-select rounded-3" required>
                        <option value="post_test" {{ $tugas->tipe == 'post_test' ? 'selected' : '' }}>Post Test</option>
                        <option value="ulangan" {{ $tugas->tipe == 'ulangan' ? 'selected' : '' }}>Ulangan</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control rounded-3" rows="4" required>{{ $tugas->deskripsi }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="file_path" class="form-label">File Baru (jika ingin mengganti)</label>
                    <input type="file" name="file_path" id="file_path" class="form-control rounded-3">
                </div>

                <div class="col-md-6">
                    <label for="link" class="form-label">Link</label>
                    <input type="text" name="link" id="link" class="form-control rounded-3" value="{{ $tugas->link }}">
                </div>

                <div class="col-md-6">
                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select rounded-3" required>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}" {{ $tugas->mata_pelajaran_id == $m->id ? 'selected' : '' }}>{{ $m->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="guru_id" class="form-label">Guru</label>
                    <select name="guru_id" id="guru_id" class="form-select rounded-3" required>
                        @foreach($guru as $g)
                            <option value="{{ $g->id }}" {{ $tugas->guru_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="tanggal_deadline" class="form-label">Tanggal Deadline</label>
                    <input type="date" name="tanggal_deadline" id="tanggal_deadline" class="form-control rounded-3" value="{{ $tugas->tanggal_deadline }}" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.tugas.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
