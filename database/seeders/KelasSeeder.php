<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Matkul;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
        $jamOptions = [
            '07:00 - 08:40',
            '08:50 - 11:30',
            '12:30 - 14:10',
            '17:00 - 18:40',
            '19:00 - 20:40',
        ];
        $ruangOptions = ['R101', 'R102', 'R103', 'R201', 'R202', 'R203', 'Lab1', 'Lab2'];

        $matkuls = Matkul::all();
        $usedDosenSlots = [];  
        $usedRuangSlots = [];  

        $count = 0;
        $kodeIndex = 1;

        while ($count < 15) {
            $matkul = $matkuls->random();
            $dosenId = $matkul->dosen_id ?? Dosen::inRandomOrder()->value('id');
            $hari = $hariOptions[array_rand($hariOptions)];
            $jam = $jamOptions[array_rand($jamOptions)];
            $ruang = $ruangOptions[array_rand($ruangOptions)];

            $dosenKey = $dosenId . '|' . $hari . '|' . $jam;
            $ruangKey = $ruang . '|' . $hari . '|' . $jam;

            if (isset($usedDosenSlots[$dosenKey]) || isset($usedRuangSlots[$ruangKey])) {
                continue;
            }

            $usedDosenSlots[$dosenKey] = true;
            $usedRuangSlots[$ruangKey] = true;

            Kelas::create([
                'kode_kelas' => chr(65 + ($kodeIndex % 3)), // A, B, C
                'mata_kuliah_id' => $matkul->id,
                'dosen_id' => $dosenId,
                'hari' => $hari,
                'jam' => $jam,
                'tahun_ajaran' => '2025/2026',
                'ruang_kelas' => $ruang,
                'jumlah_max' => rand(25, 40),
                'jumlah_mahasiswa' => 0,
                'semester' => 'Ganjil',
            ]);

            $kodeIndex++;
            $count++;
        }
    }
}