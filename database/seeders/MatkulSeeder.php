<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Matkul;
use Illuminate\Database\Seeder;

class MatkulSeeder extends Seeder
{
    public function run(): void
    {
        $namaMatkul = [
            'Pemrograman Web', 'Basis Data', 'Struktur Data', 'Algoritma Pemrograman',
            'Jaringan Komputer', 'Sistem Operasi', 'Rekayasa Perangkat Lunak',
            'Kecerdasan Buatan', 'Pemrograman Mobile', 'Statistika',
            'Manajemen Proyek TI', 'Interaksi Manusia dan Komputer',
            'Keamanan Siber', 'Pemrograman Berorientasi Objek', 'Data Mining',
        ];

        $jurusanIds = Jurusan::pluck('id')->toArray();
        $dosenIds = Dosen::pluck('id')->toArray();

        foreach ($namaMatkul as $index => $nama) {
            Matkul::create([
                'jurusan_id' => $jurusanIds[array_rand($jurusanIds)],
                'dosen_id' => $dosenIds[array_rand($dosenIds)],
                'nama_mk' => $nama,
                'kode_mk' => 'MK' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'sks' => rand(2, 4),
            ]);
        }
    }
}