@extends('layouts.app')

@section('title', 'Kelola Kelas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Kelola Kelas</h3>
    <a href="{{ route('admin.kelas.create') }}" class="btn btn-primary">+ Tambah Kelas</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Kelas</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Ruang</th>
            <th>Tahun Ajaran</th>
            <th>Semester</th>
            <th>Kuota</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kelas as $index => $k)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $k->kode_kelas }}</td>
            <td>{{ $k->matkul->nama_mk ?? '-' }}</td>
            <td>{{ $k->dosen->fullname ?? '-' }}</td>
            <td>{{ $k->hari }}</td>
            <td>{{ $k->jam }}</td>
            <td>{{ $k->ruang_kelas }}</td>
            <td>{{ $k->tahun_ajaran }}</td>
            <td>{{ $k->semester }}</td>
            <td>{{ $k->jumlah_mahasiswa }}/{{ $k->jumlah_max }}</td>
            <td>
                <a href="{{ route('admin.kelas.edit', $k->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.kelas.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="11" class="text-center">Belum ada data.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection