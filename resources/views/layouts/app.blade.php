<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
   <style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f1f5f9;
        color: #1e293b;
    }

    .sidebar {
        width: 260px;
        height: 100vh;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 1rem;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.08);
        overflow-y: auto;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        padding: 0 1.5rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .sidebar-header img {
        height: 36px;
        margin-right: 10px;
    }

    .sidebar-header h4 {
        margin: 0;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .sidebar-header small {
        display: block;
        font-size: 0.7rem;
        color: #e0e7ff;
    }

    .menu-group-title {
        font-size: 0.7rem;
        padding: 0.75rem 1.5rem 0.25rem;
        color: rgba(255, 255, 255, 0.6);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .nav-link {
        color: #e0f2fe;
        padding: 0.6rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all 0.3s ease;
    }

    .nav-link:hover {
        background-color: rgba(255, 255, 255, 0.08);
        border-left-color: #facc15;
        color: #fff;
    }

    .nav-link.active {
        background-color: rgba(255, 255, 255, 0.15);
        border-left-color: #fbbf24;
        color: #fff;
    }

    .logout-section {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1rem 1.5rem;
    }

    .logout-section .nav-link {
        color: rgba(255, 255, 255, 0.8);
        padding-left: 0;
    }

    .main-content {
        margin-left: 260px;
        background-color: #f1f5f9;
        min-height: 100vh;
    }

    .navbar-custom {
        background-color: white;
        border-bottom: 1px solid #e2e8f0;
        padding: 1rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }

    .breadcrumb-nav a {
        text-decoration: none;
        color: #3b82f6;
        font-weight: 500;
    }

    .breadcrumb-nav span {
        color: #6b7280;
    }

    .user-profile {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
    }

    .user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
    }

    .user-info h6 {
        margin: 0;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .user-info small {
        font-size: 0.75rem;
        color: #6b7280;
    }

    .alert {
        border-radius: 0.5rem;
        padding: 1rem;
        margin-bottom: 1rem;
        border: none;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-card .icon {
        background-color: #e0e7ff;
        color: #1d4ed8;
        padding: 0.75rem;
        border-radius: 50%;
        font-size: 1.25rem;
    }

    .stat-card .label {
        font-size: 0.875rem;
        color: #6b7280;
    }

    .stat-card .value {
        font-size: 1.5rem;
        font-weight: 700;
    }
</style>
</head>
<body>

<!-- SIDEBAR -->
<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/logo-smp.png') }}" alt="Logo SMP">
        <h4>E-Learning<small>SMP Djama'atul Ichwan</small></h4>
    </div>

    <div class="sidebar-menu">
        @php
        if(auth()->user()->level == 'admin'){
            $menus = [
                'Main' => [
                    'dashboard' => ['Dashboard', 'tachometer-alt'],
                ],
                'Manajemen Data' => [
                    'user' => ['Pengguna', 'users'],
                    'guru' => ['Guru', 'chalkboard-teacher'],
                    'biodata' => ['Biodata', 'id-card'],
                    'kelas' => ['Kelas', 'door-open'],
                ],
                'Akademik' => [
                    'tahunakademik' => ['Tahun Akademik', 'calendar'],
                    'matapelajaran' => ['Mata Pelajaran', 'book'],
                    'jadwalpelajaran' => ['Jadwal Pelajaran', 'calendar-alt'],
                    'materi' => ['Materi', 'file-alt'],
                ],
                'Evaluasi' => [
                    'soal' => ['Soal', 'question-circle'],
                    'jawaban' => ['Jawaban', 'reply'],
                    'nilai' => ['Nilai', 'chart-bar'],
                ],
                'Interaksi' => [
                    'komentar' => ['Komentar', 'comments'],
                    'tugas' => ['Tugas', 'tasks'],
                ],
            ];
        }else if(auth()->user()->level == 'siswa'){
            $menus = [
                'Main' => [
                    'dashboard' => ['Dashboard', 'tachometer-alt'],
                ],
                'Manajemen Data' => [
                    'biodata' => ['Biodata', 'id-card'],
                ],
                'Akademik' => [
                    'materi' => ['Materi', 'file-alt'],
                ],
                'Interaksi' => [
                    'tugas' => ['Tugas', 'tasks'],
                ],
            ];
        }else if(auth()->user()->level == 'siswa'){
            $menus = [
                'Main' => [
                    'dashboard' => ['Dashboard', 'tachometer-alt'],
                ],
                'Manajemen Data' => [
                    'biodata' => ['Biodata', 'id-card'],
                ],
                'Akademik' => [
                    'materi' => ['Materi', 'file-alt'],
                ],
                'Interaksi' => [
                    'tugas' => ['Tugas', 'tasks'],
                ],
            ];
        }else if(auth()->user()->level == 'guru'){
            $menus = [
                'Main' => [
                    'dashboard' => ['Dashboard', 'tachometer-alt'],
                ],
                'Manajemen Data' => [
                    'biodata' => ['Biodata', 'id-card'],
                ],
                'Akademik' => [
                    'materi' => ['Materi', 'file-alt'],
                ],
                'Interaksi' => [
                    'tugas' => ['Tugas', 'tasks'],
                ],
            ];
        }
        @endphp

        @foreach($menus as $group => $items)
            <div class="menu-group">
                <div class="menu-group-title">{{ $group }}</div>
                <ul class="nav flex-column">
                    @foreach($items as $route => [$label, $icon])
                        <li class="nav-item">
                            @php
                                    $prefix = auth()->user()->level;
                                @endphp
                                <a class="nav-link {{ request()->is("$prefix/$route*") ? 'active' : '' }}" href="{{ url("$prefix/$route") }}">
                                <i class="fas fa-{{ $icon }}"></i>
                                <span>{{ $label }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <div class="logout-section">
        <a href="{{ route('logout') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="main-content" id="mainContent">
    <nav class="navbar-custom">
        <div class="navbar-left">
            <button id="sidebarToggle" class="btn btn-light">
                <i class="fas fa-bars"></i>
            </button>
            <div class="breadcrumb-nav ms-3">
                <a href="{{ url('admin/dashboard') }}">Dashboard</a>
                @if(!request()->is('admin/dashboard'))
                    <i class="fas fa-chevron-right mx-2"></i>
                    <span>@yield('page-title', 'Page')</span>
                @endif
            </div>
        </div>

        <div class="dropdown">
            <div class="user-profile" data-bs-toggle="dropdown">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h6>{{ auth()->user()->nama }}</h6>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
                <i class="fas fa-chevron-down ms-2 text-muted"></i>
            </div>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="content-wrapper p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mainContent = document.getElementById('mainContent');

        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
            }
        });

        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !sidebarToggle.contains(event.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
            }
        });

        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    });
</script>
@stack('scripts')

</body>
</html>
