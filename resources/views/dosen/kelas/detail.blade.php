@extends('layouts.app')

@section('title', 'Detail Kelas')

@section('content')
<h3 class="mb-1">{{ $kelas->matkul->nama_mk ?? '-' }} - {{ $kelas->kode_kelas }}</h3>
<p class="text-muted mb-4">{{ $kelas->hari }} / {{ $kelas->jam }} - Ruang {{ $kelas->ruang_kelas }} ({{ $kelas->tahun_ajaran }}, {{ $kelas->semester }})</p>

<a href="{{ route('dosen.dashboard') }}" class="btn btn-secondary btn-sm mb-4">&larr; Kembali</a>

<h5>Mahasiswa Pending</h5>
<table class="table table-bordered table-striped mb-5">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pending as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->krs->mahasiswa->fullname ?? '-' }}</td>
            <td>{{ $item->krs->mahasiswa->NIM ?? '-' }}</td>
            <td>
                <form action="{{ route('dosen.krs.approve', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-success">Approve</button>
                </form>
                <form action="{{ route('dosen.krs.reject', $item->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-danger">Reject</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">Tidak ada mahasiswa pending.</td></tr>
        @endforelse
    </tbody>
</table>

<h5>Mahasiswa Approved</h5>
<table class="table table-bordered table-striped mb-5">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
        </tr>
    </thead>
    <tbody>
        @forelse($approved as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->krs->mahasiswa->fullname ?? '-' }}</td>
            <td>{{ $item->krs->mahasiswa->NIM ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center">Belum ada mahasiswa yang disetujui.</td></tr>
        @endforelse
    </tbody>
</table>

<h5>Mahasiswa Rejected</h5>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rejected as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->krs->mahasiswa->fullname ?? '-' }}</td>
            <td>{{ $item->krs->mahasiswa->NIM ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center">Tidak ada mahasiswa yang ditolak.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection