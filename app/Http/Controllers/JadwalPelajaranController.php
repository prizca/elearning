<?php

namespace App\Http\Controllers;

use App\Models\JadwalPelajaran;
use App\Models\MataPelajaran;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class JadwalPelajaranController extends Controller
{
    /**
     * Menampilkan semua data jadwal pelajaran.
     */
    public function index()
    {
        $jadwalpelajaran = JadwalPelajaran::with(['mataPelajaran', 'tahunAkademik'])->get();
        return view('admin.jadwalpelajaran.index', compact('jadwalpelajaran'));
    }

    /**
     * Menampilkan form tambah jadwal pelajaran.
     */
    public function create()
    {
        $mapel = MataPelajaran::all();
        $tahun = TahunAkademik::all();
        return view('admin.jadwalpelajaran.create', compact('mapel', 'tahun'));
    }

    /**
     * Menyimpan data jadwal pelajaran baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'hari' => 'required|string|max:20',
            'kelas' => 'required|string|max:10',
            'tahun_akademik_id' => 'required|exists:tahun_akademiks,id',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        JadwalPelajaran::create([
            'hari' => $request->hari,
            'kelas' => $request->kelas,
            'tahun_akademik_id' => $request->tahun_akademik_id,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
        ]);

        return redirect()->route('admin.jadwalpelajaran.index')->with('success', 'Jadwal pelajaran berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit jadwal pelajaran.
     */
    public function edit($id)
    {
        $jadwal = JadwalPelajaran::findOrFail($id);
        $mapel = MataPelajaran::all();
        $tahun = TahunAkademik::all();

        return view('admin.jadwalpelajaran.edit', compact('jadwal', 'mapel', 'tahun'));
    }

    /**
     * Memperbarui data jadwal pelajaran.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'hari' => 'required|string|max:20',
            'kelas' => 'required|string|max:10',
            'tahun_akademik_id' => 'required|exists:tahun_akademiks,id',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'mata_pelajaran_id' => 'required|exists:mata_pelajaran,id',
        ]);

        $jadwal = JadwalPelajaran::findOrFail($id);
        $jadwal->update([
            'hari' => $request->hari,
            'kelas' => $request->kelas,
            'tahun_akademik_id' => $request->tahun_akademik_id,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
        ]);

        return redirect()->route('admin.jadwalpelajaran.index')->with('success', 'Jadwal pelajaran berhasil diperbarui.');
    }

    /**
     * Menghapus data jadwal pelajaran.
     */
    public function destroy($id)
    {
        $jadwal = JadwalPelajaran::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('admin.jadwalpelajaran.index')->with('success', 'Jadwal pelajaran berhasil dihapus.');
    }
}
