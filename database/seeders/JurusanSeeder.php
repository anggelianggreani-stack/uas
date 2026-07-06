<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = [
            ['nama_jurusan' => 'Teknik Informatika', 'kode_jurusan' => 'TI'],
            ['nama_jurusan' => 'Sistem Informasi', 'kode_jurusan' => 'SI'],
            ['nama_jurusan' => 'Teknik Elektro', 'kode_jurusan' => 'TE'],
            ['nama_jurusan' => 'Manajemen', 'kode_jurusan' => 'MJ'],
            ['nama_jurusan' => 'Akuntansi', 'kode_jurusan' => 'AK'],
        ];

        foreach ($jurusans as $jurusan) {
            Jurusan::create($jurusan);
        }
    }
}