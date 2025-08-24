@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Tambah Materi</h4>

        <form action="{{ route('admin.materi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="judul" class="form-label">Judul Materi</label>
                    <input type="text" name="judul" id="judul" class="form-control rounded-3" required placeholder="Contoh: Materi Sistem Peredaran Darah">
                </div>

                <div class="col-md-6">
                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select rounded-3" required>
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_pelajaran }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control rounded-3" rows="4" placeholder="Tulis penjelasan atau tujuan pembelajaran..."></textarea>
                </div>

                <div class="col-md-6">
                    <label for="file_path" class="form-label">Upload File (PDF / DOC)</label>
                    <input type="file" name="file_path" id="file_path" class="form-control rounded-3">
                </div>

                <div class="col-md-6">
                    <label for="video_path" class="form-label">Upload Video (MP4)</label>
                    <input type="file" name="video_path" id="video_path" class="form-control rounded-3">
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
