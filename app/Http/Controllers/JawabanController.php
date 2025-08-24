<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Soal;
use Illuminate\Http\Request;

class JawabanController extends Controller
{
    public function index()
    {
        $jawabans = Jawaban::with('soals')->get();
        return view('admin.jawaban.index', compact('jawabans'));
    }

    public function create()
    {
        $soals = Soal::all(); // Untuk pilihan soal di dropdown
        return view('admin.jawaban.create', compact('soals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'soal_id' => 'required|exists:soal,id',
            'kunci_jawaban' => 'required|string|max:255',
        ]);

        Jawaban::create($request->only('soal_id', 'kunci_jawaban'));

        return redirect()->route('admin.jawaban.index')->with('success', 'Jawaban berhasil ditambahkan.');
    }

    public function edit(Jawaban $jawaban)
    {
        $soals = Soal::all();
        return view('admin.jawaban.edit', compact('jawaban', 'soals'));
    }

    public function update(Request $request, Jawaban $jawaban)
{
    $request->validate([
        'soal_id' => 'required|exists:soals,id',
        'kunci_jawaban' => 'required|string|max:255',
    ]);

    $jawaban->update([
        'soal_id' => $request->soal_id,
        'kunci_jawaban' => $request->kunci_jawaban,
    ]);

    return redirect()->route('admin.jawaban.index')->with('success', 'Jawaban berhasil diperbarui.');
}
}