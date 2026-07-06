@extends('layouts.app')

@section('title', 'Dosen Dashboard')

@section('content')
<h3 class="mb-4">Kelas yang Diampu</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Kelas</th>
            <th>Mata Kuliah</th>
            <th>Hari / Jam</th>
            <th>Ruang</th>
            <th>Pending</th>
            <th>Approved</th>
            <th>Rejected</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kelas as $index => $k)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $k->kode_kelas }}</td>
            <td>{{ $k->matkul->nama_mk ?? '-' }}</td>
            <td>{{ $k->hari }} / {{ $k->jam }}</td>
            <td>{{ $k->ruang_kelas }}</td>
            <td><span class="badge bg-warning text-dark">{{ $k->pending_count }}</span></td>
            <td><span class="badge bg-success">{{ $k->approved_count }}</span></td>
            <td><span class="badge bg-danger">{{ $k->declined_count }}</span></td>
            <td>
                <a href="{{ route('dosen.kelas.detail', $k->id) }}" class="btn btn-sm btn-primary">Detail</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center">Belum ada kelas yang diampu.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection