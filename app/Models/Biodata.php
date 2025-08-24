<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Biodata extends Model
{
    use HasFactory;

    protected $table = 'biodata';

    protected $fillable = ['id', 'username', 'nis', 'ttl', 'alamat', 'kelas'];

    // Tambahkan relasi ke User (opsional tapi disarankan)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
