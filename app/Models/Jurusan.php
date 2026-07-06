<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';

    protected $fillable = [
        'nama_jurusan',
        'kode_jurusan',
    ];

    public function dosen()
    {
        return $this->hasMany(Dosen::class, 'jurusan_id');
    }

    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'jurusan_id');
    }

    public function matkul()
    {
        return $this->hasMany(Matkul::class, 'jurusan_id');
    }
}