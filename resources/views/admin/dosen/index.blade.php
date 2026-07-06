@extends('layouts.app')

@section('title', 'Kelola Dosen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Dosen</h3>
    <a href="{{ route('admin.dosen.create') }}" class="btn btn-primary">+ Tambah Dosen</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>NIDN</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dosens as $index => $dosen)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $dosen->fullname }}</td>
            <td>{{ $dosen->NIP }}</td>
            <td>{{ $dosen->NIDN }}</td>
            <td>{{ $dosen->jurusan->nama_jurusan ?? '-' }}</td>
            <td>
                <a href="{{ route('admin.dosen.edit', $dosen->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.dosen.destroy', $dosen->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection