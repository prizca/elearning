<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\MataPelajaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TugasController extends Controller
{
    public function index()
    {
        $tugas = Tugas::with(['mapel', 'guru'])->get();
        return view('admin.tugas.index', compact('tugas'));
    }

    public function create()
    {
        $mapel = MataPelajaran::all();
        $guru = User::where('level', 'guru')->get();
        return view('admin.tugas.create', compact('mapel', 'guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tipe' => 'required|in:post_test,ulangan',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'required|exists:users,id',
            'tanggal_deadline' => 'required|date',
        ]);

        $filePath = null;
        if ($request->hasFile('file_path')) {
            $filePath = $request->file('file_path')->store('tugas', 'public');
        }

        Tugas::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
            'file_path' => $filePath,
            'link' => $request->link,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'tanggal_deadline' => $request->tanggal_deadline,
        ]);

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $tugas = Tugas::findOrFail($id);
        $mapel = MataPelajaran::all();
        $guru = User::where('level', 'guru')->get();
        return view('admin.tugas.edit', compact('tugas', 'mapel', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $tugas = Tugas::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'tipe' => 'required|in:post_test,ulangan',
            'mata_pelajaran_id' => 'required|exists:mata_pelajarans,id',
            'guru_id' => 'required|exists:users,id',
            'tanggal_deadline' => 'required|date',
        ]);

        $filePath = $tugas->file_path;
        if ($request->hasFile('file_path')) {
            if ($filePath) Storage::disk('public')->delete($filePath);
            $filePath = $request->file('file_path')->store('tugas', 'public');
        }

        $tugas->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
            'file_path' => $filePath,
            'link' => $request->link,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'guru_id' => $request->guru_id,
            'tanggal_deadline' => $request->tanggal_deadline,
        ]);

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        if ($tugas->file_path) {
            Storage::disk('public')->delete($tugas->file_path);
        }
        $tugas->delete();

        return redirect()->route('admin.tugas.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
