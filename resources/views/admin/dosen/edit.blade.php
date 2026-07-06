@extends('layouts.app')

@section('title', 'Edit Dosen')

@section('content')
<h3 class="mb-4">Edit Dosen</h3>

<form action="{{ route('admin.dosen.update', $dosen->id) }}" method="POST" style="max-width: 600px;">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="fullname" class="form-control" value="{{ old('fullname', $dosen->fullname) }}" required>
        @error('fullname') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan_id" class="form-select" required>
            @foreach($jurusans as $jurusan)
                <option value="{{ $jurusan->id }}" {{ old('jurusan_id', $dosen->jurusan_id) == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->nama_jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">NIP</label>
        <input type="text" name="NIP" class="form-control" value="{{ old('NIP', $dosen->NIP) }}" required>
        @error('NIP') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">NIDN</label>
        <input type="text" name="NIDN" class="form-control" value="{{ old('NIDN', $dosen->NIDN) }}" required>
        @error('NIDN') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Pendidikan Terakhir</label>
        <input type="text" name="pendidikan_terakhir" class="form-control" value="{{ old('pendidikan_terakhir', $dosen->pendidikan_terakhir) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tempat Lahir</label>
        <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $dosen->tempat_lahir) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $dosen->tanggal_lahir) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" required>{{ old('alamat', $dosen->alamat) }}</textarea>
        @error('alamat') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.dosen.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection