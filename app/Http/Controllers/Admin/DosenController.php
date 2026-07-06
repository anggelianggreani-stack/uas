<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with('jurusan')->get();
        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        $jurusans = Jurusan::all();
        return view('admin.dosen.create', compact('jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'jurusan_id' => 'required|exists:jurusan,id',
            'NIP' => 'required|string|unique:dosen,NIP',
            'NIDN' => 'required|string|unique:dosen,NIDN',
            'pendidikan_terakhir' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|string',
            'alamat' => 'required|string',
        ]);

        $user = User::create([
            'name' => $request->fullname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'dosen',
        ]);

        Dosen::create([
            'user_id' => $user->id,
            'jurusan_id' => $request->jurusan_id,
            'fullname' => $request->fullname,
            'NIP' => $request->NIP,
            'NIDN' => $request->NIDN,
            'pendidikan_terakhir' => $request->pendidikan_terakhir,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        $jurusans = Jurusan::all();
        return view('admin.dosen.edit', compact('dosen', 'jurusans'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'jurusan_id' => 'required|exists:jurusan,id',
            'NIP' => 'required|string|unique:dosen,NIP,' . $dosen->id,
            'NIDN' => 'required|string|unique:dosen,NIDN,' . $dosen->id,
            'pendidikan_terakhir' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|string',
            'alamat' => 'required|string',
        ]);

        $dosen->update($request->only(
            'fullname', 'jurusan_id', 'NIP', 'NIDN',
            'pendidikan_terakhir', 'tempat_lahir', 'tanggal_lahir', 'alamat'
        ));

        if ($dosen->user) {
            $dosen->user->update(['name' => $request->fullname]);
        }

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil diupdate.');
    }

    public function destroy(Dosen $dosen)
    {
        if ($dosen->user) {
            $dosen->user->delete();
        }
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus.');
    }
}