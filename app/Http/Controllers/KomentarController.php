<?php

namespace App\Http\Controllers; 


use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\User;
use App\Models\Materi;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function index()
    {
        $komentars = Komentar::with(['user', 'materi'])->get();
        return view('admin.komentar.index', compact('komentars'));
    }

    public function create()
    {
        $users = User::all();
        $materis = Materi::all();
        return view('admin.komentar.create', compact('users', 'materis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'materi_id' => 'required|exists:materis,id',
            'komentar' => 'required|string',
        ]);

        Komentar::create($request->all());

        return redirect()->route('admin.komentar.index')->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $komentar = Komentar::findOrFail($id);
        $users = User::all();
        $materis = Materi::all();
        return view('admin.komentar.edit', compact('komentar', 'users', 'materis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'materi_id' => 'required|exists:materis,id',
            'komentar' => 'required|string',
        ]);

        $komentar = Komentar::findOrFail($id);
        $komentar->update($request->all());

        return redirect()->route('admin.komentar.index')->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $komentar = Komentar::findOrFail($id);
        $komentar->delete();

        return redirect()->route('admin.komentar.index')->with('success', 'Komentar berhasil dihapus.');
    }
}
