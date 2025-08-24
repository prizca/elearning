<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Materi;
use App\Models\MataPelajaran;
use Illuminate\Support\Facades\Storage;

class MateriController extends Controller
{
    public function index()
    {
        $materis = Materi::with('mataPelajaran')->get();
        return view('admin.materi.index', compact('materis'));
    }

    public function create()
    {
        $mapel = MataPelajaran::all();
        return view('admin.materi.create', compact('mapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx',
            'video_path' => 'nullable|file|mimes:mp4',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        $filePath = $request->file('file_path') ? $request->file('file_path')->store('materi/files', 'public') : null;
        $videoPath = $request->file('video_path') ? $request->file('video_path')->store('materi/videos', 'public') : null;

        Materi::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_path' => $filePath,
            'video_path' => $videoPath,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
        ]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $materi = Materi::findOrFail($id);
        $mapel = MataPelajaran::all();
        return view('admin.materi.edit', compact('materi', 'mapel'));
    }

    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx',
            'video_path' => 'nullable|file|mimes:mp4',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        // Handle file update
        if ($request->hasFile('file_path')) {
            if ($materi->file_path) Storage::disk('public')->delete($materi->file_path);
            $materi->file_path = $request->file('file_path')->store('materi/files', 'public');
        }

        if ($request->hasFile('video_path')) {
            if ($materi->video_path) Storage::disk('public')->delete($materi->video_path);
            $materi->video_path = $request->file('video_path')->store('materi/videos', 'public');
        }

        $materi->update([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
        ]);

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->file_path) Storage::disk('public')->delete($materi->file_path);
        if ($materi->video_path) Storage::disk('public')->delete($materi->video_path);

        $materi->delete();

        return redirect()->route('admin.materi.index')->with('success', 'Materi berhasil dihapus.');
    }
}
