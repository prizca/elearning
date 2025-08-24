@extends('layouts.app')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body text-white p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="mb-2">Selamat Datang, {{ auth()->user()->nama ?? 'User' }}!</h3>
                            <p class="mb-0 opacity-75">Semangat belajar hari ini!</p>
                            <small class="opacity-75">
                                <i class="fas fa-calendar me-1"></i>
                                {{ now()->format('l, d F Y') }}
                            </small>
                        </div>
                        <div class="col-md-4 text-end">
                            <i class="fas fa-graduation-cap" style="font-size: 3rem; opacity: 0.2;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        @foreach (['Materi Tersedia' => 'materiCount', 'Tugas Aktif' => 'tugasAktif', 'Tugas Selesai' => 'tugasSelesai', 'Rata-rata Nilai' => 'rataRataNilai'] as $label => $var)
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted mb-1">{{ $label }}</h6>
                    <h3 class="mb-0 fw-bold">{{ isset($$var) ? $$var : '-' }}</h3>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Placeholder Tugas Terbaru -->
    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Tugas Terbaru</h5>
                    <p class="text-muted">Belum ada data tugas.</p>
                </div>
            </div>
        </div>

        <!-- Sidebar: Jadwal & Pengumuman -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Jadwal Hari Ini</h5>
                    <p class="text-muted">Belum ada jadwal.</p>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Pengumuman</h5>
                    <p class="text-muted">Belum ada pengumuman.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Belajar -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Progress Belajar</h5>
                    <p class="text-muted">Belum ada progress.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
