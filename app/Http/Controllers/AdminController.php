<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TahunAkademik;
use App\Models\MataPelajaran;
use App\Models\JadwalPelajaran;
use App\Models\Materi;
use App\Models\Tugas;
use App\Models\Nilai;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');

        $this->middleware(function ($request, $next) {
            /** @var \App\Models\User|null $user */
            $user = auth()->user();

            if (!$user || !$user->isAdmin()) {
                return redirect()->route('login');
            }

            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalSiswa = User::byLevel('siswa')->count();
        $totalGuru = User::byLevel('guru')->count();
        $totalOrtu = User::byLevel('ortu')->count();
        $totalMataPelajaran = MataPelajaran::count();
        $totalTugas = Tugas::count();
        $totalMateri = Materi::count();

        return view('admin.dashboard', compact(
            'totalSiswa',
            'totalGuru',
            'totalOrtu',
            'totalMataPelajaran',
            'totalTugas',
            'totalMateri'
        ));
    }
    public function biodata()
{
    return view('admin.biodata.index');
}

    
}
