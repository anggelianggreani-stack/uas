@extends('layouts.app')

@section('title', 'Detail KRS')

@section('content')
<h3 class="mb-4">Detail KRS</h3>

<table class="table table-bordered" style="max-width: 600px;">
    <tr>
        <th style="width: 200px;">Mata Kuliah</th>
        <td>{{ $krsDetail->kelas->matkul->nama_mk ?? '-' }}</td>
    </tr>
    <tr>
        <th>Kode Kelas</th>
        <td>{{ $krsDetail->kelas->kode_kelas ?? '-' }}</td>
    </tr>
    <tr>
        <th>Dosen</th>
        <td>{{ $krsDetail->kelas->dosen->fullname ?? '-' }}</td>
    </tr>
    <tr>
        <th>Hari / Jam</th>
        <td>{{ $krsDetail->kelas->hari ?? '-' }} / {{ $krsDetail->kelas->jam ?? '-' }}</td>
    </tr>
    <tr>
        <th>Ruang</th>
        <td>{{ $krsDetail->kelas->ruang_kelas ?? '-' }}</td>
    </tr>
    <tr>
        <th>Tahun Akademik</th>
        <td>{{ $krsDetail->krs->tahun_akademik ?? '-' }}</td>
    </tr>
    <tr>
        <th>Semester</th>
        <td>{{ $krsDetail->krs->semester ?? '-' }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>
            @if($krsDetail->status == 'approved')
                <span class="badge bg-success">Approved</span>
            @elseif($krsDetail->status == 'declined')
                <span class="badge bg-danger">Rejected</span>
            @else
                <span class="badge bg-warning text-dark">Pending</span>
            @endif
        </td>
    </tr>
</table>

<a href="{{ route('krs.index') }}" class="btn btn-secondary">&larr; Kembali</a>
@endsection