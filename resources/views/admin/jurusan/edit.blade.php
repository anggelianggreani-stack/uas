@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
<h3 class="mb-4">Edit Jurusan</h3>

<form action="{{ route('admin.jurusan.update', $jurusan->id) }}" method="POST" style="max-width: 500px;">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Jurusan</label>
        <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required>
        @error('nama_jurusan') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Kode Jurusan</label>
        <input type="text" name="kode_jurusan" class="form-control" value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" required>
        @error('kode_jurusan') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.jurusan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection