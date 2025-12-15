<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'jurusan',
        'wali_kelas_id'
    ];

    public function waliKelas()
{
    // Artinya: Data Kelas ini "milik" satu Guru
    // Parameter 2 ('wali_kelas_id') adalah nama kolom di tabel kelas
    // Parameter 3 ('id') adalah nama kolom primary key di tabel guru
    return $this->belongsTo(Guru::class, 'wali_kelas_id', 'id');
}
}
