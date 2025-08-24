<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\User;
use App\Models\Tugas;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilais = Nilai::with(['siswa', 'tugas'])->get();
        return view('admin.nilai.index', compact('nilais'));
    }

    public function create()
    {
        $siswas = User::where('level', 'siswa')->get(); // asumsi role siswa
        $tugas = Tugas::all();
        return view('admin.nilai.create', compact('siswas', 'tugas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'angka' => 'required|integer|min:0|max:100',
            'siswa_id' => 'required|exists:users,id',
            'tugas_id' => 'required|exists:tugas,id',
        ]);

        Nilai::create($request->all());

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $siswas = User::where('role', 'siswa')->get();
        $tugas = Tugas::all();
        return view('admin.nilai.edit', compact('nilai', 'siswas', 'tugas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'angka' => 'required|integer|min:0|max:100',
            'siswa_id' => 'required|exists:users,id',
            'tugas_id' => 'required|exists:tugas,id',
        ]);

        $nilai = Nilai::findOrFail($id);
        $nilai->update($request->all());

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();

        return redirect()->route('admin.nilai.index')->with('success', 'Nilai berhasil dihapus.');
    }
}
