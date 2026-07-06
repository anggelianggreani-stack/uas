@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<h3 class="mb-4">Tambah Mata Kuliah</h3>

<form action="{{ route('admin.matkul.store') }}" method="POST" style="max-width: 600px;">
    @csrf
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <select name="jurusan_id" class="form-select" required>
            <option value="">-- Pilih Jurusan --</option>
            @foreach($jurusans as $jurusan)
                <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->nama_jurusan }}</option>
            @endforeach
        </select>
        @error('jurusan_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Dosen Pengampu</label>
        <select name="dosen_id" class="form-select">
            <option value="">-- Pilih Dosen (opsional) --</option>
            @foreach($dosens as $dosen)
                <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>{{ $dosen->fullname }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Kode Mata Kuliah</label>
        <input type="text" name="kode_mk" class="form-control" value="{{ old('kode_mk') }}" required>
        @error('kode_mk') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Nama Mata Kuliah</label>
        <input type="text" name="nama_mk" class="form-control" value="{{ old('nama_mk') }}" required>
        @error('nama_mk') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">SKS</label>
        <input type="number" name="sks" class="form-control" value="{{ old('sks') }}" min="1" max="6" required>
        @error('sks') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.matkul.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection