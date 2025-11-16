@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4 fw-bold">👥 Daftar Anggota</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($members as $index => $member)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>
                        @if($member->status)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </td>
                    <td>{{ $member->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.members.show', $member->id) }}" class="btn btn-sm btn-info">👁️ Lihat</a>

                        <form action="{{ route('admin.members.toggleStatus', $member->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm {{ $member->status ? 'btn-warning' : 'btn-success' }}">
                                {{ $member->status ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.members.destroy', $member->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada anggota</td></tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mt-3">⬅ Kembali ke Dashboard</a>
</div>
@endsection
