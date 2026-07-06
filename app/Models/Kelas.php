<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'kode_kelas',
        'mata_kuliah_id',
        'dosen_id',
        'hari',
        'jam',
        'tahun_ajaran',
        'ruang_kelas',
        'jumlah_max',
        'jumlah_mahasiswa',
        'semester',
    ];

    public function matkul()
    {
        return $this->belongsTo(Matkul::class, 'mata_kuliah_id');
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class, 'dosen_id');
    }

    public function krsDetail()
    {
        return $this->hasMany(KrsDetail::class, 'kelas_id');
    }
}