@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to bottom right, #f8fbff, #eef3ff);
        font-family: 'Poppins', sans-serif;
    }

    .library-container {
        max-width: 1100px;
        margin: 60px auto;
        padding: 20px;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .page-header h2 {
        font-weight: 700;
        color: #0d6efd;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-back {
        background: #6c757d;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 500;
        padding: 10px 18px;
        transition: 0.3s;
    }

    .btn-back:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }

    .card-section {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        margin-bottom: 40px;
    }

    .card-section h4 {
        font-weight: 600;
        color: #0d6efd;
        margin-bottom: 20px;
    }

    table th {
        background-color: #0d6efd;
        color: white;
        text-align: center;
    }

    table td {
        vertical-align: middle !important;
    }

    .btn-borrow {
        background: linear-gradient(90deg, #0d6efd, #4a8fff);
        border: none;
        color: white;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 12px;
        transition: 0.3s;
    }

    .btn-borrow:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }

    .badge {
        font-size: 0.9rem;
    }
</style>

<div class="library-container">

    {{-- Header --}}
    <div class="page-header">
        <h2>📚 Daftar Buku</h2>
        <a href="{{ route('member.dashboard') }}" class="btn btn-back">
            ⬅️ Kembali ke Dashboard
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    {{-- Daftar Buku --}}
    <div class="card-section">
        <h4>📖 Koleksi Buku</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $index => $book)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $book->judul }}</td>
                            <td>{{ $book->penulis }}</td>
                            <td>
                                <form action="{{ route('member.books.borrow', $book->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn-borrow btn-sm">Ajukan Pinjam</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada buku tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="card-section">
        <h4>📄 Riwayat Peminjaman</h4>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Status</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $t)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td class="text-start">{{ $t->book->judul ?? '-' }}</td>
                            <td>
                                @if($t->status === 'Menunggu Persetujuan')
                                    <span class="badge bg-secondary">{{ $t->status }}</span>
                                @elseif($t->status === 'Dipinjam')
                                    <span class="badge bg-warning text-dark">{{ $t->status }}</span>
                                @elseif($t->status === 'Dikembalikan')
                                    <span class="badge bg-success">{{ $t->status }}</span>
                                @else
                                    <span class="badge bg-light text-muted">Tidak Diketahui</span>
                                @endif
                            </td>
                            <td>{{ $t->tanggal_pinjam ?? '-' }}</td>
                            <td>{{ $t->tanggal_kembali ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">
                                Belum ada riwayat peminjaman
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
