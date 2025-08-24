<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use App\Models\Tugas;
use App\Models\Materi;
use App\Models\MataPelajaran;

class SiswaController extends Controller
{
    public function index()
    {
        return view('siswa.dashboard');
    }
    public function dashboard()
    {
        $userId = auth()->user()->username;

        $biodata = Biodata::where('username', $userId)->first();
$materis = Materi::with('mata_pelajarans')->latest()->take(5)->get();

        $tugas = Tugas::where('kelas', $biodata->kelas)->latest()->take(5)->get();

        if (!$biodata) {
            return redirect()->route('admin.biodata.create')
                ->with('error', 'Silakan lengkapi biodata terlebih dahulu.');
        }


        return view('siswa.dashboard', compact('biodata', 'materis', 'tugas'));
    }
   public function biodata()
{
    $biodata = auth()->user(); // jika user sudah memiliki kolom seperti biodata langsung
    return view('siswa.biodata.index', compact('biodata'));
}


}
