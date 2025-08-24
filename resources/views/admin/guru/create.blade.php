@extends('layouts.app')

@section('title', 'Tambah Guru')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="mb-4">Tambah Data Guru</h4>

        <form action="{{ route('admin.guru.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama_guru" class="form-label">Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email Guru</label>
                    <input type="email" name="email" class="form-control rounded-3" required>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.guru.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
