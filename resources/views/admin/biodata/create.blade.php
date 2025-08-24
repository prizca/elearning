
@extends('layouts.app')
@section('title', 'Tambah Biodata')

@section('content')
<div class="container-fluid">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h4 class="mb-4">Tambah Data Biodata</h4>

        <form action="{{ route('admin.biodata.store') }}" method="POST">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Nama</label>
                    <input type="text" name="username" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="nis" class="form-label">NIS</label>
                    <input type="text" name="nis" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="ttl" class="form-label">Tempat, Tanggal Lahir</label>
                    <input type="text" name="ttl" class="form-control rounded-3" required>
                </div>

                <div class="col-md-6">
                    <label for="kelas" class="form-label">Kelas</label>
                    <select name="kelas" class="form-select rounded-3" required>
                        <option value="">-- Pilih Kelas --</option>
                        <option value="7">7</option>
                        <option value="8">8</option>
                        <option value="9">9</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control rounded-3" rows="3" required></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.biodata.index') }}" class="btn btn-outline-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
