@extends('layouts.app')

@section('title', 'Riwayat KRS')

@section('content')
<h3 class="mb-4">Riwayat KRS</h3>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>No</th>
            <th>Tahun Akademik</th>
            <th>Semester</th>
            <th>Mata Kuliah</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($riwayat as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $item->krs->tahun_akademik ?? '-' }}</td>
            <td>{{ $item->krs->semester ?? '-' }}</td>
            <td>{{ $item->kelas->matkul->nama_mk ?? '-' }}</td>
            <td>
                @if($item->status == 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($item->status == 'declined')
                    <span class="badge bg-danger">Rejected</span>
                @else
                    <span class="badge bg-warning text-dark">Pending</span>
                @endif
            </td>
            <td>
                <a href="{{ route('krs.show', $item->id) }}" class="btn btn-sm btn-primary">Detail</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada riwayat KRS.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection