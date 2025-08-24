<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = ['nama_guru', 'email'];

    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class);
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class);
    }
}
