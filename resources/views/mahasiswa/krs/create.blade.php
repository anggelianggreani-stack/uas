@extends('layouts.app')

@section('title', 'Tambah KRS')

@section('content')
<h3 class="mb-4">Tambah KRS</h3>

<div class="card mb-4" style="max-width: 600px;">
    <div class="card-body">
        <h5 class="card-title">Langkah 1: Pilih Mata Kuliah</h5>
        <form action="{{ route('krs.create') }}" method="GET" class="d-flex gap-2">
            <select name="mata_kuliah_id" class="form-select" required>
                <option value="">-- Pilih Mata Kuliah --</option>
                @foreach($matkuls as $mk)
                    <option value="{{ $mk->id }}" {{ $selectedMatkul && $selectedMatkul->id == $mk->id ? 'selected' : '' }}>
                        {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                    </option>
                @endforeach
            </select>
            <button class="btn btn-secondary">Cari Kelas</button>
        </form>
    </div>
</div>

@if($selectedMatkul)
<div class="card" style="max-width: 600px;">
    <div class="card-body">
        <h5 class="card-title">Langkah 2: Pilih Kelas untuk {{ $selectedMatkul->nama_mk }}</h5>

        @if($kelasList->isEmpty())
            <p class="text-muted">Belum ada kelas tersedia untuk mata kuliah ini.</p>
        @else
        <form action="{{ route('krs.store') }}" method="POST">
            @csrf
            <input type="hidden" name="mata_kuliah_id" value="{{ $selectedMatkul->id }}">

            <div class="mb-3">
                <label class="form-label">Kelas</label>
                <select name="kelas_id" class="form-select" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id }}">
                            {{ $k->kode_kelas }} - {{ $k->dosen->fullname ?? '-' }} - {{ $k->hari }} {{ $k->jam }} - {{ $k->ruang_kelas }} ({{ $k->jumlah_mahasiswa }}/{{ $k->jumlah_max }})
                        </option>
                    @endforeach
                </select>
                @error('kelas_id') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary">Ajukan KRS</button>
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-secondary">Batal</a>
        </form>
        @endif
    </div>
</div>
@endif
@endsection