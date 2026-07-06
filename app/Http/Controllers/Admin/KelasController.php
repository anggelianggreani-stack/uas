<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Matkul;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    private array $hariOptions = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'];
    private array $jamOptions = [
        '07:00 - 08:40',
        '08:50 - 11:30',
        '12:30 - 14:10',
        '17:00 - 18:40',
        '19:00 - 20:40',
    ];

    public function index()
    {
        $kelas = Kelas::with(['matkul', 'dosen'])->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $matkuls = Matkul::all();
        $dosens = Dosen::all();
        $hariOptions = $this->hariOptions;
        $jamOptions = $this->jamOptions;
        return view('admin.kelas.create', compact('matkuls', 'dosens', 'hariOptions', 'jamOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kelas' => 'required|string|max:20',
            'mata_kuliah_id' => 'required|exists:matkul,id',
            'dosen_id' => 'required|exists:dosen,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam' => 'required|string',
            'tahun_ajaran' => 'required|string',
            'ruang_kelas' => 'required|string',
            'jumlah_max' => 'required|integer|min:1',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        Kelas::create($request->only(
            'kode_kelas', 'mata_kuliah_id', 'dosen_id', 'hari', 'jam',
            'tahun_ajaran', 'ruang_kelas', 'jumlah_max', 'semester'
        ));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(Kelas $kelas)
    {   
        $matkuls = Matkul::all();
        $dosens = Dosen::all();
        $hariOptions = $this->hariOptions;
        $jamOptions = $this->jamOptions;
        return view('admin.kelas.edit', compact('kelas', 'matkuls', 'dosens', 'hariOptions', 'jamOptions'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'kode_kelas' => 'required|string|max:20',
            'mata_kuliah_id' => 'required|exists:matkul,id',
            'dosen_id' => 'required|exists:dosen,id',
            'hari' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'jam' => 'required|string',
            'tahun_ajaran' => 'required|string',
            'ruang_kelas' => 'required|string',
            'jumlah_max' => 'required|integer|min:1',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $kelas->update($request->only(
            'kode_kelas', 'mata_kuliah_id', 'dosen_id', 'hari', 'jam',
            'tahun_ajaran', 'ruang_kelas', 'jumlah_max', 'semester'
        ));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diupdate.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();
        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}