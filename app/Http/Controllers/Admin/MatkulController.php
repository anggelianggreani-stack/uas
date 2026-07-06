<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\Matkul;
use Illuminate\Http\Request;

class MatkulController extends Controller
{
    public function index()
    {
        $matkuls = Matkul::with(['jurusan', 'dosen'])->get();
        return view('admin.matkul.index', compact('matkuls'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        $dosens = Dosen::all();
        return view('admin.matkul.create', compact('jurusans', 'dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusan,id',
            'dosen_id' => 'nullable|exists:dosen,id',
            'nama_mk' => 'required|string|max:255',
            'kode_mk' => 'required|string|unique:matkul,kode_mk',
            'sks' => 'required|integer|min:1|max:6',
        ]);

        Matkul::create($request->only('jurusan_id', 'dosen_id', 'nama_mk', 'kode_mk', 'sks'));

        return redirect()->route('admin.matkul.index')->with('success', 'Mata Kuliah berhasil ditambahkan.');
    }

    public function edit(Matkul $matkul)
    {
        $jurusans = Jurusan::all();
        $dosens = Dosen::all();
        return view('admin.matkul.edit', compact('matkul', 'jurusans', 'dosens'));
    }

    public function update(Request $request, Matkul $matkul)
    {
        $request->validate([
            'jurusan_id' => 'required|exists:jurusan,id',
            'dosen_id' => 'nullable|exists:dosen,id',
            'nama_mk' => 'required|string|max:255',
            'kode_mk' => 'required|string|unique:matkul,kode_mk,' . $matkul->id,
            'sks' => 'required|integer|min:1|max:6',
        ]);

        $matkul->update($request->only('jurusan_id', 'dosen_id', 'nama_mk', 'kode_mk', 'sks'));

        return redirect()->route('admin.matkul.index')->with('success', 'Mata Kuliah berhasil diupdate.');
    }

    public function destroy(Matkul $matkul)
    {
        $matkul->delete();
        return redirect()->route('admin.matkul.index')->with('success', 'Mata Kuliah berhasil dihapus.');
    }
}