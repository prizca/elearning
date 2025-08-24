@extends('layouts.app')

@section('title', 'Daftar Materi')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Daftar Materi</h4>
            <a href="{{ route('admin.materi.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Materi
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Mata Pelajaran</th>
                        <th>File</th>
                        <th>Video</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materis as $materi)
                        <tr>
                            <td>{{ $materi->judul }}</td>
                            <td>{{ $materi->deskripsi ?? '-' }}</td>
                            <td>{{ $materi->mataPelajaran->nama_pelajaran ?? '-' }}</td>
                            <td>
                                @if($materi->file_path)
                                    <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">Lihat File</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($materi->video_path)
                                    <a href="{{ asset('storage/' . $materi->video_path) }}" target="_blank" class="btn btn-sm btn-outline-success">Lihat Video</a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.materi.edit', $materi->id) }}" class="btn btn-warning btn-sm me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.materi.destroy', $materi->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada materi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
