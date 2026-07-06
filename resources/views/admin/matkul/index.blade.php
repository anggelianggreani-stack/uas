@extends('layouts.app')

@section('title', 'Kelola Mata Kuliah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Mata Kuliah</h3>
    <a href="{{ route('admin.matkul.create') }}" class="btn btn-primary">+ Tambah Mata Kuliah</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>SKS</th>
            <th>Jurusan</th>
            <th>Dosen</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($matkuls as $index => $mk)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $mk->kode_mk }}</td>
            <td>{{ $mk->nama_mk }}</td>
            <td>{{ $mk->sks }}</td>
            <td>{{ $mk->jurusan->nama_jurusan ?? '-' }}</td>
            <td>{{ $mk->dosen->fullname ?? '-' }}</td>
            <td>
                <a href="{{ route('admin.matkul.edit', $mk->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.matkul.destroy', $mk->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection