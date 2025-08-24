@extends('layouts.app')

@section('title', 'Biodata Siswa')

@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="col-md-8">
        <div class="text-center mb-4">
            <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center"
                style="width: 100px; height: 100px; background: #6b73ff; color: white; font-size: 40px;">
                {{ strtoupper(substr($biodata->username, 0, 1)) }}
            </div>
            <h3 class="mt-3 fw-bold">Biodata Saya</h3>
            <p class="text-muted">Informasi lengkap tentang data pribadi Anda</p>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="mb-4 fw-semibold"><i class="bi bi-person-lines-fill me-2"></i>Informasi Biodata</h5>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <tbody>
                            <tr>
                                <th style="width: 200px;">ID</th>
                                <td>{{ $biodata->id }}</td>
                            </tr>
                            <tr>
                                <th>Username</th>
                                <td>{{ $biodata->username }}</td>
                            </tr>
                            <tr>
                                <th>NIS</th>
                                <td>{{ $biodata->nis }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $biodata->tanggal_lahir}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>{{ $biodata->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Kelas</th>
                                <td>{{ $biodata->kelas }}</td>
                            </tr>
                            {{-- <tr>
                                <th>Dibuat Pada</th>
                                <td>{{ $biodata->created_at->translatedFormat('d F Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Terakhir Diperbarui</th>
                                <td>{{ $biodata->updated_at->translatedFormat('d F Y H:i') }}</td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
