<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Builder;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'password',
        'level',
        'nama',
        'nis',
        'tanggal_lahir',
        'alamat',
        'kelas',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // 🔹 Relasi untuk guru
    public function mataPelajaran()
    {
        return $this->hasMany(MataPelajaran::class, 'guru_id');
    }

    // 🔹 Relasi untuk tugas yang dibuat guru
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'guru_id');
    }

    // 🔹 Relasi untuk nilai siswa
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }

    // 🔹 Relasi untuk komentar
    public function komentar()
    {
        return $this->hasMany(Komentar::class);
    }

    // ✅ Scope untuk filter berdasarkan level
    public function scopeByLevel(Builder $query, $level)
    {
        return $query->where('level', $level);
    }

    // ✅ Cek level user
    public function isAdmin()
    {
        return $this->level === 'admin';
    }

    public function isGuru()
    {
        return $this->level === 'guru';
    }

    public function isSiswa()
    {
        return $this->level === 'siswa';
    }

    public function isOrtu()
    {
        return $this->level === 'ortu';
    }
}
