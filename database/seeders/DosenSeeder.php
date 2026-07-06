<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        // Fixed login account so the demo credentials in the docs stay valid
        $user = User::create([
            'name' => 'Budi Santoso',
            'email' => 'dosen@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'dosen',
        ]);

        Dosen::create([
            'user_id' => $user->id,
            'jurusan_id' => 1,
            'fullname' => 'Budi Santoso',
            'NIP' => '198001012010011001',
            'NIDN' => '0001018001',
            'pendidikan_terakhir' => 'S2',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1980-01-01',
            'alamat' => 'Jl. Merdeka No. 1, Jakarta',
        ]);

        // Extra random dosen data
        $faker = \Faker\Factory::create('id_ID');
        $jurusanIds = Jurusan::pluck('id');
        $pendidikan = ['S2', 'S3'];

        for ($i = 2; $i <= 15; $i++) {
            $name = $faker->name();

            $user = User::create([
                'name' => $name,
                'email' => 'dosen' . $i . '@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'dosen',
            ]);

            Dosen::create([
                'user_id' => $user->id,
                'jurusan_id' => $jurusanIds->random(),
                'fullname' => $name,
                'NIP' => '19' . $faker->numerify('###########'),
                'NIDN' => $faker->numerify('##########'),
                'pendidikan_terakhir' => $pendidikan[array_rand($pendidikan)],
                'tempat_lahir' => $faker->city(),
                'tanggal_lahir' => $faker->date('Y-m-d', '2000-01-01'),
                'alamat' => $faker->address(),
            ]);
        }
    }
}