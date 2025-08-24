<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'file_path',
        'video_path',
        'mata_pelajaran_id'
    ];

    public function mata_pelajarans()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }
    
}
