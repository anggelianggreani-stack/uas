<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAKAD - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

    <nav class="navbar navbar-expand navbar-dark bg-dark shadow-sm px-3">
        <span class="navbar-brand fw-bold">
            <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD
        </span>

        <div class="ms-auto dropdown">
            <button class="btn btn-dark d-flex align-items-center dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <span class="badge rounded-pill bg-secondary me-2">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                {{ auth()->user()->name }}
                <span class="badge bg-primary ms-2 text-uppercase">{{ auth()->user()->role }}</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form method="POST" action="{{ route('logout') }}" class="px-2">
                        @csrf
                        <button class="dropdown-item text-danger" type="submit">
                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            <div class="col-md-3 col-lg-2 bg-white border-end p-0" style="min-height: calc(100vh - 56px);">
                <div class="list-group list-group-flush pt-3">

                    @if(auth()->user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a href="{{ route('admin.mahasiswa.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
                            <i class="bi bi-people-fill me-2"></i>Kelola Mahasiswa
                        </a>
                        <a href="{{ route('admin.dosen.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
                            <i class="bi bi-person-badge-fill me-2"></i>Kelola Dosen
                        </a>
                        <a href="{{ route('admin.kelas.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                            <i class="bi bi-door-open-fill me-2"></i>Kelola Kelas
                        </a>
                        <a href="{{ route('admin.jurusan.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.jurusan.*') ? 'active' : '' }}">
                            <i class="bi bi-diagram-3-fill me-2"></i>Kelola Jurusan
                        </a>
                        <a href="{{ route('admin.matkul.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('admin.matkul.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-bookmark-fill me-2"></i>Kelola Mata Kuliah
                        </a>

                    @elseif(auth()->user()->role == 'dosen')
                        <a href="{{ route('dosen.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('dosen.dashboard') || request()->routeIs('dosen.kelas.*') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>

                    @else
                        <a href="{{ route('mahasiswa.dashboard') }}" class="list-group-item list-group-item-action {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a href="{{ route('krs.index') }}" class="list-group-item list-group-item-action {{ request()->routeIs('krs.*') ? 'active' : '' }}">
                            <i class="bi bi-journal-text me-2"></i>Daftar KRS
                        </a>
                    @endif

                </div>
            </div>

            <div class="col-md-9 col-lg-10 p-4">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>