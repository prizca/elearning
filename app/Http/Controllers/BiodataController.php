<?php

// app/Http/Controllers/BiodataController.php
namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        $biodata = Biodata::all();
        return view('admin.biodata.index', compact('biodata'));
    }

    public function create()
    {
        return view('admin.biodata.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'nis' => 'required|unique:biodata',
            'ttl' => 'required',
            'alamat' => 'required',
            'kelas' => 'required|in:7,8,9'
        ]);

        Biodata::create($request->all());

        return redirect()->route('admin.biodata.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $biodata = Biodata::findOrFail($id);
        return view('admin.biodata.edit', compact('biodata'));
    }

    public function update(Request $request, $id)
    {
        $biodata = Biodata::findOrFail($id);

        $request->validate([
            'username' => 'required',
            'nis' => 'required|unique:biodata,nis,' . $biodata->id,
            'ttl' => 'required',
            'alamat' => 'required',
            'kelas' => 'required|in:7,8,9'
        ]);

        $biodata->update($request->all());

        return redirect()->route('admin.biodata.index')->with('success', 'Data berhasil diubah!');
    }

    public function destroy($id)
    {
        Biodata::findOrFail($id)->delete();
        return redirect()->route('admin.biodata.index')->with('success', 'Data berhasil dihapus!');
    }
    public function biodataSaya()
{
    $username = auth()->user()->username;

    // Ambil data biodata siswa berdasarkan username yang login
    $biodata = Biodata::where('username', $username)->firstOrFail();

    // Pisahkan tempat dan tanggal lahir dari kolom ttl
    [$tempat_lahir, $tanggal_lahir] = explode(',', $biodata->ttl);

    return view('siswa.biodata.index', compact('biodata', 'tempat_lahir', 'tanggal_lahir'));
}
public function biodata()
{
    $biodata = auth()->user(); // jika user sudah memiliki kolom seperti biodata langsung
    return view('siswa.biodata.index', compact('biodata'));
}

}

