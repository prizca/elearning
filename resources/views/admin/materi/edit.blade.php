@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Materi</h4>

        <form action="{{ route('admin.materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-12">
                    <label for="judul" class="form-label">Judul Materi</label>
                    <input type="text" name="judul" id="judul" class="form-control rounded-3" required value="{{ $materi->judul }}">
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control rounded-3" rows="3">{{ $materi->deskripsi }}</textarea>
                </div>

                <div class="col-md-6">
                    <label for="file_path" class="form-label">File (Opsional)</label>
                    @if($materi->file_path)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-file-alt me-1"></i> Lihat File Lama
                            </a>
                        </div>
                    @endif
                    <input type="file" name="file_path" id="file_path" class="form-control rounded-3">
                </div>

                <div class="col-md-6">
                    <label for="video_path" class="form-label">Video (Opsional)</label>
                    @if($materi->video_path)
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $materi->video_path) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="fas fa-play-circle me-1"></i> Lihat Video Lama
                            </a>
                        </div>
                    @endif
                    <input type="file" name="video_path" id="video_path" class="form-control rounded-3">
                </div>

                <div class="col-md-6">
                    <label for="mata_pelajaran_id" class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" id="mata_pelajaran_id" class="form-select rounded-3" required>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}" {{ $materi->mata_pelajaran_id == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_pelajaran }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.materi.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
