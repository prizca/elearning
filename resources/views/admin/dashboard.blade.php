

@extends('layouts.app')

@section('title', 'Daashboard')

@section('content')
 <div class="stats-grid">
    <div class="stat-card">
        <div>
            <div class="label">Total User</div>
            <div class="value">{{ $userCount ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-users"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="label">Total Guru</div>
            <div class="value">{{ $guruCount ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="label">Total Kelas</div>
            <div class="value">{{ $kelasCount ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-door-open"></i></div>
    </div>
    <div class="stat-card">
        <div>
            <div class="label">Total Tugas</div>
            <div class="value">{{ $tugasCount ?? 0 }}</div>
        </div>
        <div class="icon"><i class="fas fa-tasks"></i></div>
    </div>
</div>
@endsection
