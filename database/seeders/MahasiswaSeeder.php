<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([
            'name' => 'Andi Wijaya',
            'email' => 'mahasiswa@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id' => $user->id,
            'jurusan_id' => 1,
            'fullname' => 'Andi Wijaya',
            'NIM' => '2021010001',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2003-05-10',
            'alamat' => 'Jl. Sudirman No. 10, Bandung',
        ]);

        $faker = \Faker\Factory::create('id_ID');
        $jurusanIds = Jurusan::pluck('id');

        for ($i = 2; $i <= 20; $i++) {
            $name = $faker->name();

            $user = User::create([
                'name' => $name,
                'email' => 'mahasiswa' . $i . '@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
            ]);

            Mahasiswa::create([
                'user_id' => $user->id,
                'jurusan_id' => $jurusanIds->random(),
                'fullname' => $name,
                'NIM' => '2021' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'tempat_lahir' => $faker->city(),
                'tanggal_lahir' => $faker->date('Y-m-d', '2005-01-01'),
                'alamat' => $faker->address(),
            ]);
        }
    }
}