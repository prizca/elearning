<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Soal;
use Illuminate\Http\Request;

class SoalController extends Controller
{
    /**
     * Tampilkan semua soal.
     */
    public function index()
    {
        $soals = Soal::latest()->get();
        return view('admin.soal.index', compact('soals'));
    }

    /**
     * Tampilkan form tambah soal.
     */
    public function create()
    {
        return view('admin.soal.create');
    }

    /**
     * Simpan soal baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
        ]);

        Soal::create([
            'pertanyaan' => $request->pertanyaan,
        ]);

        return redirect()->route('admin.soal.index')->with('success', 'Soal berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit soal.
     */
    public function edit($id)
    {
        $soal = Soal::findOrFail($id);
        return view('admin.soal.edit', compact('soal'));
    }

    /**
     * Update soal yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'pertanyaan' => 'required|string',
        ]);

        $soal = Soal::findOrFail($id);
        $soal->update([
            'pertanyaan' => $request->pertanyaan,
        ]);

        return redirect()->route('admin.soal.index')->with('success', 'Soal berhasil diperbarui.');
    }

    /**
     * Hapus soal.
     */
    public function destroy($id)
    {
        $soal = Soal::findOrFail($id);
        $soal->delete();

        return redirect()->route('admin.soal.index')->with('success', 'Soal berhasil dihapus.');
    }
}
