<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalPelajaran extends Model
{
    use HasFactory;

    protected $table = 'jadwal_pelajaran';
    
    protected $fillable = [
    'hari',
    'kelas',
    'tahun_akademik_id',
    'jam_mulai',
    'jam_selesai',
    'mata_pelajaran_id',
];

public function mataPelajaran()
{
    return $this->belongsTo(MataPelajaran::class);
}

public function tahunAkademik()
{
    return $this->belongsTo(TahunAkademik::class);
}

}

