<?php
namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\Tugas;
use App\Models\Nilai;

class DashboardController extends Controller {
    public function index()
{
    $user = auth()->user();
    $materiCount = Materi::count();
    $tugasAktif = Tugas::where('status', 'aktif')->count();
    $tugasSelesai = Tugas::where('user_id', $user->id)->where('status', 'selesai')->count();
    $rataRataNilai = Nilai::where('user_id', $user->id)->avg('nilai');
    
    return view('siswa.dashboard', compact('materiCount', 'tugasAktif', 'tugasSelesai', 'rataRataNilai'));
}
}
