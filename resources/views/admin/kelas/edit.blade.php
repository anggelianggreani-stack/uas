@extends('layouts.app')

@section('title', 'Edit Kelas')

@section('content')
<h3 class="mb-4">Edit Kelas</h3>

<form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" style="max-width: 600px;">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Kode Kelas</label>
        <input type="text" name="kode_kelas" class="form-control" value="{{ old('kode_kelas', $kelas->kode_kelas) }}" required>
        @error('kode_kelas') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Mata Kuliah</label>
        <select name="mata_kuliah_id" class="form-select" required>
            @foreach($matkuls as $mk)
                <option value="{{ $mk->id }}" {{ old('mata_kuliah_id', $kelas->mata_kuliah_id) == $mk->id ? 'selected' : '' }}>{{ $mk->nama_mk }}</option>
            @endforeach
        </select>
        @error('mata_kuliah_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Dosen</label>
        <select name="dosen_id" class="form-select" required>
            @foreach($dosens as $dosen)
                <option value="{{ $dosen->id }}" {{ old('dosen_id', $kelas->dosen_id) == $dosen->id ? 'selected' : '' }}>{{ $dosen->fullname }}</option>
            @endforeach
        </select>
        @error('dosen_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Hari</label>
        <select name="hari" class="form-select" required>
            @foreach($hariOptions as $hari)
                <option value="{{ $hari }}" {{ old('hari', $kelas->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
            @endforeach
        </select>
        @error('hari') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Jam</label>
        <select name="jam" class="form-select" required>
            @foreach($jamOptions as $jam)
                <option value="{{ $jam }}" {{ old('jam', $kelas->jam) == $jam ? 'selected' : '' }}>{{ $jam }}</option>
            @endforeach
        </select>
        @error('jam') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Ruang Kelas</label>
        <input type="text" name="ruang_kelas" class="form-control" value="{{ old('ruang_kelas', $kelas->ruang_kelas) }}" required>
        @error('ruang_kelas') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Tahun Ajaran</label>
        <input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $kelas->tahun_ajaran) }}" required>
        @error('tahun_ajaran') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Semester</label>
        <select name="semester" class="form-select" required>
            <option value="Ganjil" {{ old('semester', $kelas->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
            <option value="Genap" {{ old('semester', $kelas->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
        </select>
        @error('semester') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Kuota Maksimal</label>
        <input type="number" name="jumlah_max" class="form-control" value="{{ old('jumlah_max', $kelas->jumlah_max) }}" min="1" required>
        @error('jumlah_max') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection