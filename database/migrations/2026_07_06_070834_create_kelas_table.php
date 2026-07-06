<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kelas');
            $table->foreignId('mata_kuliah_id')->constrained('matkul')->cascadeOnDelete();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->enum('hari', [
                'Senin',
                'Selasa',
                'Rabu',
                'Kamis',
                'Jumat'
            ]);
            $table->enum('jam', [
                '07:00 - 08:40',
                '08:50 - 11:30',
                '12:30 - 14:10',
                '17:00 - 18:40',
                '19:00 - 20:40'
            ]);
            $table->string('tahun_ajaran');
            $table->string('ruang_kelas');
            $table->integer('jumlah_max');
            $table->integer('jumlah_mahasiswa')->default(0);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['dosen_id', 'hari', 'jam', 'tahun_ajaran', 'semester']);
            $table->unique(['ruang_kelas', 'hari', 'jam', 'tahun_ajaran', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};