<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Models\User;

class MataPelajaranController extends Controller
{
    /**
     * Tampilkan daftar semua mata pelajaran.
     */
    public function index()
    {
        $matapelajarans = MataPelajaran::with('guru')->get();
        return view('admin.matapelajaran.index', compact('matapelajarans'));
    }

    /**
     * Tampilkan form untuk menambah mata pelajaran.
     */
    public function create()
    {
        $gurus = User::where('level', 'guru')->get(); // hanya user dengan peran guru
        return view('admin.matapelajaran.create', compact('gurus'));
    }

    /**
     * Simpan data mata pelajaran baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelajaran' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'guru_id' => 'required|exists:users,id',
        ]);

        MataPelajaran::create($request->only(['nama_pelajaran', 'kelas', 'guru_id']));

        return redirect()->route('admin.matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit untuk mata pelajaran.
     */
    public function edit($id)
    {
        $matapelajaran = MataPelajaran::findOrFail($id);
        $gurus = User::where('level', 'guru')->get(); // konsisten
        return view('admin.matapelajaran.edit', compact('matapelajaran', 'gurus'));
    }

    /**
     * Perbarui data mata pelajaran.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_pelajaran' => 'required|string|max:100',
            'kelas' => 'required|string|max:10',
            'guru_id' => 'required|exists:users,id',
        ]);

        $matapelajaran = MataPelajaran::findOrFail($id);
        $matapelajaran->update($request->only(['nama_pelajaran', 'kelas', 'guru_id']));

        return redirect()->route('admin.matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil diperbarui.');
    }

    /**
     * Hapus data mata pelajaran.
     */
    public function destroy($id)
    {
        $matapelajaran = MataPelajaran::findOrFail($id);
        $matapelajaran->delete();

        return redirect()->route('admin.matapelajaran.index')
                         ->with('success', 'Mata pelajaran berhasil dihapus.');
    }
}
