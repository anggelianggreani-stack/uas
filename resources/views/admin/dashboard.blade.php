@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h3 class="mb-1">Selamat Datang, {{ auth()->user()->name }}</h3>
<p class="text-muted mb-4">Pilih menu di bawah untuk mengelola data akademik.</p>

<div class="row g-4">
    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.mahasiswa.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 border-all border-4 border-primary h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-people-fill fs-1 text-primary me-3"></i>
                    <div>
                        <h5 class="card-title mb-0 text-dark">Kelola Mahasiswa</h5>
                        <small class="text-muted">Data & akun mahasiswa</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.dosen.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 border-all border-4 border-success h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-person-badge-fill fs-1 text-success me-3"></i>
                    <div>
                        <h5 class="card-title mb-0 text-dark">Kelola Dosen</h5>
                        <small class="text-muted">Data & akun dosen</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.kelas.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 border-all border-4 border-warning h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-door-open-fill fs-1 text-warning me-3"></i>
                    <div>
                        <h5 class="card-title mb-0 text-dark">Kelola Kelas</h5>
                        <small class="text-muted">Jadwal & ruang kelas</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.jurusan.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 border-all border-4 border-info h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-diagram-3-fill fs-1 text-info me-3"></i>
                    <div>
                        <h5 class="card-title mb-0 text-dark">Kelola Jurusan</h5>
                        <small class="text-muted">Program studi</small>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-lg-4">
        <a href="{{ route('admin.matkul.index') }}" class="text-decoration-none">
            <div class="card shadow-sm border-0 border-all border-4 border-danger h-100">
                <div class="card-body d-flex align-items-center">
                    <i class="bi bi-journal-bookmark-fill fs-1 text-danger me-3"></i>
                    <div>
                        <h5 class="card-title mb-0 text-dark">Kelola Mata Kuliah</h5>
                        <small class="text-muted">Daftar mata kuliah & SKS</small>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection