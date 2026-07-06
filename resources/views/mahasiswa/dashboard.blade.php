@extends('layouts.app')

@section('title', 'Mahasiswa Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Mata Kuliah yang Diambil</h3>
    <a href="{{ route('krs.create') }}" class="btn btn-primary">+ Tambah KRS</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Mata Kuliah</th>
            <th>Kelas</th>
            <th>Dosen</th>
            <th>Hari / Jam</th>
            <th>SKS</th>
        </tr>
    </thead>
    <tbody>
        @forelse($matkulDiambil as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->kelas->matkul->nama_mk ?? '-' }}</td>
            <td>{{ $item->kelas->kode_kelas ?? '-' }}</td>
            <td>{{ $item->kelas->dosen->fullname ?? '-' }}</td>
            <td>{{ $item->kelas->hari ?? '-' }} / {{ $item->kelas->jam ?? '-' }}</td>
            <td>{{ $item->kelas->matkul->sks ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada mata kuliah yang disetujui.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection