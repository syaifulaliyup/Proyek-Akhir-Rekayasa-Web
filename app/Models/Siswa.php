<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Siswa extends Model
{
    use HasFactory;
    protected $fillable = [
        'kelas_id',
        'nis',
        'nama_siswa',
        'tanggal_lahir',
        'alamat'
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }
}
