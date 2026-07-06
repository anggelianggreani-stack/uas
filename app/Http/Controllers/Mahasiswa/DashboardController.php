<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KrsDetail;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $matkulDiambil = $mahasiswa
            ? KrsDetail::with(['kelas.matkul', 'kelas.dosen'])
                ->whereHas('krs', function ($q) use ($mahasiswa) {
                    $q->where('mahasiswa_id', $mahasiswa->id);
                })
                ->where('status', 'approved')
                ->get()
            : collect();

        return view('mahasiswa.dashboard', compact('matkulDiambil'));
    }
}