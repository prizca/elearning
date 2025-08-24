<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';
    
    protected $fillable = [
        'judul',
        'deskripsi',
        'tipe',
        'file_path',
        'link',
        'mata_pelajaran_id',
        'guru_id',
        'tanggal_deadline'
    ];

    protected $casts = [
        'tanggal_deadline' => 'date'
    ];

    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}

