<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $fillable = [
        'user_id',
        'jurusan_id',
        'fullname',
        'NIP',
        'NIDN',
        'pendidikan_terakhir',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    public function matkul()
    {
        return $this->hasMany(Matkul::class, 'dosen_id');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class, 'dosen_id');
    }
}