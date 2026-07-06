<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Krs;
use App\Models\KrsDetail;
use App\Models\Matkul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KrsController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $riwayat = $mahasiswa
            ? KrsDetail::with(['kelas.matkul', 'krs'])
                ->whereHas('krs', function ($q) use ($mahasiswa) {
                    $q->where('mahasiswa_id', $mahasiswa->id);
                })
                ->latest()
                ->get()
            : collect();

        return view('mahasiswa.krs.index', compact('riwayat'));
    }

    public function show(KrsDetail $krsDetail)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa || $krsDetail->krs->mahasiswa_id != $mahasiswa->id) {
            abort(403, 'Akses ditolak.');
        }

        $krsDetail->load(['kelas.matkul', 'kelas.dosen', 'krs']);

        return view('mahasiswa.krs.show', compact('krsDetail'));
    }

    public function create(Request $request)
    {
        $matkuls = Matkul::all();

        $kelasList = collect();
        $selectedMatkul = null;

        if ($request->filled('mata_kuliah_id')) {
            $selectedMatkul = Matkul::find($request->mata_kuliah_id);
            $kelasList = Kelas::where('mata_kuliah_id', $request->mata_kuliah_id)->get();
        }

        return view('mahasiswa.krs.create', compact('matkuls', 'kelasList', 'selectedMatkul'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required|exists:matkul,id',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            return back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $kelas = Kelas::findOrFail($request->kelas_id);

        $alreadyTaken = KrsDetail::where('kelas_id', $kelas->id)
            ->whereHas('krs', function ($q) use ($mahasiswa) {
                $q->where('mahasiswa_id', $mahasiswa->id);
            })
            ->exists();

        if ($alreadyTaken) {
            return back()->with('error', 'Anda sudah mengambil kelas ini.');
        }

        if ($kelas->jumlah_mahasiswa >= $kelas->jumlah_max) {
            return back()->with('error', 'Kuota kelas ini sudah penuh.');
        }

        $krs = Krs::firstOrCreate([
            'mahasiswa_id' => $mahasiswa->id,
            'tahun_akademik' => $kelas->tahun_ajaran,
            'semester' => $kelas->semester,
        ]);

        KrsDetail::create([
            'krs_id' => $krs->id,
            'kelas_id' => $kelas->id,
            'status' => 'pending',
        ]);

        return redirect()->route('krs.index')->with('success', 'KRS berhasil diajukan, menunggu persetujuan dosen.');
    }
}