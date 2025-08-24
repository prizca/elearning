@extends('layouts.app')

@section('title', 'Edit Jadwal Pelajaran')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="mb-4">Edit Jadwal Pelajaran</h4>

        <form action="{{ route('admin.jadwalpelajaran.update', $jadwal->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Hari</label>
                    <input type="text" name="hari" class="form-control rounded-3" value="{{ $jadwal->hari }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Kelas</label>
                    <input type="text" name="kelas" class="form-control rounded-3" value="{{ $jadwal->kelas }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control rounded-3" value="{{ $jadwal->jam_mulai }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control rounded-3" value="{{ $jadwal->jam_selesai }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Mata Pelajaran</label>
                    <select name="mata_pelajaran_id" class="form-select rounded-3" required>
                        @foreach($mapel as $m)
                            <option value="{{ $m->id }}" {{ $jadwal->mata_pelajaran_id == $m->id ? 'selected' : '' }}>
                                {{ $m->nama_pelajaran }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tahun Akademik</label>
                    <select name="tahun_akademik_id" class="form-select rounded-3" required>
                        @foreach($tahun as $t)
                            <option value="{{ $t->id }}" {{ $jadwal->tahun_akademik_id == $t->id ? 'selected' : '' }}>
                                {{ $t->tahun }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                <a href="{{ route('admin.jadwalpelajaran.index') }}" class="btn btn-outline-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
