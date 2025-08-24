@extends('layouts.app')

@section('title', 'Daftar Mata Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Daftar Mata Pelajaran</h4>
            <a href="{{ route('admin.matapelajaran.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Mata Pelajaran
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Nama Pelajaran</th>
                        <th>Kelas</th>
                        <th>Nama Guru</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matapelajarans as $index => $mapel)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mapel->nama_pelajaran }}</td>
                        <td>{{ $mapel->kelas }}</td>
                        <td>{{ $mapel->guru->name ?? '-' }}</td>
                        <td>
                            <a href="{{ route('admin.matapelajaran.edit', $mapel->id) }}" class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.matapelajaran.destroy', $mapel->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus?')" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data mata pelajaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
