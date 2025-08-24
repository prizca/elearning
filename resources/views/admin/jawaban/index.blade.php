@extends('layouts.app')

@section('title', 'Daftar Jawaban')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Daftar Jawaban</h4>
            <a href="{{ route('admin.jawaban.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Jawaban
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle rounded-3">
                <thead class="table-light">
                    <tr>
                        <th style="width: 5%">ID</th>
                        <th>Pertanyaan</th>
                        <th style="width: 25%">Kunci Jawaban</th>
                        <th style="width: 15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jawabans as $jawaban)
                        <tr>
                            <td>{{ $jawaban->id }}</td>
                            <td>{{ Str::limit($jawaban->soal->pertanyaan ?? 'Soal Tidak Ditemukan', 60) }}</td>
                            <td>{{ $jawaban->kunci_jawaban }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.jawaban.edit', $jawaban->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.jawaban.destroy', $jawaban->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jawaban ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">Belum ada data jawaban.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
