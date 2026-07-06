@extends('layouts.app')

@section('title', 'Kelola Jurusan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Jurusan</h3>
    <a href="{{ route('admin.jurusan.create') }}" class="btn btn-primary">+ Tambah Jurusan</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Jurusan</th>
            <th>Kode Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($jurusans as $index => $jurusan)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $jurusan->nama_jurusan }}</td>
            <td>{{ $jurusan->kode_jurusan }}</td>
            <td>
                <a href="{{ route('admin.jurusan.edit', $jurusan->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.jurusan.destroy', $jurusan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection