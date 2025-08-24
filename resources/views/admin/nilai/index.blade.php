@extends('layouts.app')

@section('title', 'Daftar Nilai')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Daftar Nilai Siswa</h4>
            <a href="{{ route('admin.nilai.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Nilai
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Siswa</th>
                        <th>Tugas</th>
                        <th>Nilai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilais as $nilai)
                        <tr>
                            <td>{{ $nilai->siswa->name ?? '-' }}</td>
                            <td>{{ $nilai->tugas->judul ?? '-' }}</td>
                            <td><span class="badge bg-info text-dark px-3 py-2">{{ $nilai->angka }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.nilai.edit', $nilai->id) }}" class="btn btn-warning btn-sm me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.nilai.destroy', $nilai->id) }}" method="POST" class="d-inline">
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
                            <td colspan="4" class="text-center text-muted py-4">Belum ada nilai yang ditambahkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
