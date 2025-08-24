<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function index()
    {
        $tahunakademiks = TahunAkademik::orderBy('tahun', 'desc')->get();
        return view('admin.tahunakademik.index', compact('tahunakademiks'));
    }

    public function create()
    {
        return view('admin.tahunakademik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun' => 'required|string|max:10',
            'semester' => 'required|in:ganjil,genap',
        ]);

        // Jika tahun ini diaktifkan, nonaktifkan yang lain dulu
        if ($request->has('aktif')) {
            TahunAkademik::where('aktif', true)->update(['aktif' => false]);
        }

        TahunAkademik::create([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.tahunakademik.index')->with('success', 'Tahun akademik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tahunakademik = TahunAkademik::findOrFail($id);
        return view('admin.tahunakademik.edit', compact('tahunakademik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tahun' => 'required|string|max:10',
            'semester' => 'required|in:ganjil,genap',
        ]);

        $tahunakademik = TahunAkademik::findOrFail($id);

        if ($request->has('aktif')) {
            TahunAkademik::where('aktif', true)->update(['aktif' => false]);
        }

        $tahunakademik->update([
            'tahun' => $request->tahun,
            'semester' => $request->semester,
            'aktif' => $request->has('aktif'),
        ]);

        return redirect()->route('admin.tahunakademik.index')->with('success', 'Tahun akademik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tahunakademik = TahunAkademik::findOrFail($id);
        $tahunakademik->delete();

        return redirect()->route('admin.tahunakademik.index')->with('success', 'Tahun akademik berhasil dihapus.');
    }
}
