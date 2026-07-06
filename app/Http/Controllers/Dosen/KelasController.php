<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\KrsDetail;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function detail(Kelas $kelas)
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen || $kelas->dosen_id != $dosen->id) {
            abort(403, 'Akses ditolak.');
        }

        $kelas->load('matkul');

        $details = KrsDetail::with(['krs.mahasiswa'])
            ->where('kelas_id', $kelas->id)
            ->get();

        $pending = $details->where('status', 'pending');
        $approved = $details->where('status', 'approved');
        $rejected = $details->where('status', 'declined');

        return view('dosen.kelas.detail', compact('kelas', 'pending', 'approved', 'rejected'));
    }

    public function approve(KrsDetail $krsDetail)
    {
        $this->authorizeKrsDetail($krsDetail);

        $krsDetail->update(['status' => 'approved']);
        $krsDetail->kelas->increment('jumlah_mahasiswa');

        return back()->with('success', 'Mahasiswa berhasil disetujui.');
    }

    public function reject(KrsDetail $krsDetail)
    {
        $this->authorizeKrsDetail($krsDetail);

        $krsDetail->update(['status' => 'declined']);

        return back()->with('success', 'Mahasiswa berhasil ditolak.');
    }

    private function authorizeKrsDetail(KrsDetail $krsDetail)
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen || $krsDetail->kelas->dosen_id != $dosen->id) {
            abort(403, 'Akses ditolak.');
        }
    }
}