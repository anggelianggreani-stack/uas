@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
<h3 class="mb-4">Edit Mahasiswa</h3>

<form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST" style="max-width: 600px;">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $mahasiswa->fullname) }}" required>
        @error('fullname') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan_id" class="form-select" required>
            @foreach($jurusans as $jurusan)
                <option value="{{ $jurusan->id }}" {{ old('jurusan_id', $mahasiswa->jurusan_id) == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->nama_jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="NIM" class="form-control" value="{{ old('NIM', $mahasiswa->NIM) }}" required>
        @error('NIM') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $mahasiswa->tempat_lahir) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $mahasiswa->tanggal_lahir) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
        @error('alamat') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection