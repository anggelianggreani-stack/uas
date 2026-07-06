<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;

        $kelas = $dosen
            ? $dosen->kelas()->with('matkul')->withCount([
                'krsDetail as pending_count' => function ($q) {
                    $q->where('status', 'pending');
                },
                'krsDetail as approved_count' => function ($q) {
                    $q->where('status', 'approved');
                },
                'krsDetail as declined_count' => function ($q) {
                    $q->where('status', 'declined');
                },
            ])->get()
            : collect();

        return view('dosen.dashboard', compact('kelas'));
    }
}