@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(to bottom right, #f8fbff, #eef3ff);
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        max-width: 1100px;
        margin: 60px auto;
        padding: 20px;
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: #0d6efd;
        text-align: center;
        margin-bottom: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    .stats-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        justify-content: center;
        margin-bottom: 40px;
    }

    .stats-card {
        flex: 1 1 300px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        padding: 25px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(13, 110, 253, 0.15);
    }

    .stats-card h6 {
        color: #6c757d;
        font-weight: 500;
    }

    .stats-card h2 {
        font-weight: 700;
        margin-top: 10px;
    }

    .btn-main {
        background: linear-gradient(90deg, #0d6efd, #4a8fff);
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 600;
        padding: 12px 25px;
        transition: 0.3s;
    }

    .btn-main:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(13, 110, 253, 0.3);
    }

    .btn-secondary {
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
    }

    .history-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.05);
        padding: 30px;
    }

    .table th {
        background-color: #0d6efd;
        color: white;
        text-align: center;
    }

    /* Floating logout button */
    .logout-btn {
        position: fixed;
        top: 20px;
        right: 25px;
        z-index: 100;
        background: linear-gradient(90deg, #e63946, #ff6b6b);
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        box-shadow: 0 4px 12px rgba(230, 57, 70, 0.3);
    }

    .logout-btn:hover {
        transform: scale(1.05);
        background: linear-gradient(90deg, #d62828, #ff4d6d);
    }
</style>

{{-- ================= FLOATING LOGOUT BUTTON ================= --}}
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="logout-btn">
        <i class="bi bi-box-arrow-right"></i> Logout
    </button>
</form>

<div class="dashboard-container">
    <h3 class="page-title">📚 Dashboard Anggota Perpustakaan</h3>

    {{-- Pesan sukses --}}
    @if(session('success'))
        <div class="alert alert-success text-center mb-4">{{ session('success') }}</div>
    @endif

    {{-- Statistik pribadi --}}
    <div class="stats-row">
        <div class="stats-card">
            <h6>Total Peminjaman</h6>
            <h2 class="text-primary">{{ $totalBorrowed ?? 0 }}</h2>
        </div>

        <div class="stats-card">
            <h6>Buku Sedang Dipinjam</h6>
            <h2 class="text-warning">{{ $activeBorrow ?? 0 }}</h2>
        </div>

        <div class="stats-card">
            <h6>Buku Dikembalikan</h6>
            <h2 class="text-success">{{ $returnedBorrow ?? 0 }}</h2>
        </div>
    </div>

    {{-- Tombol aksi utama --}}
    <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
        <a href="{{ route('member.books.index') }}" class="btn btn-main">
            📘 Lihat Buku & Ajukan Peminjaman
        </a>
        <a href="{{ route('profile.edit') }}" class="btn btn-secondary">
            👤 Edit Profil
        </a>
    </div>

    {{-- Riwayat Peminjaman --}}
    <div class="history-section">
        <h5 class="fw-bold mb-3">📄 Riwayat Peminjaman Anda</h5>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $t)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $t->book->judul ?? '-' }}</td>
                            <td>{{ $t->tanggal_pinjam ?? '-' }}</td>
                            <td>{{ $t->tanggal_kembali ?? '-' }}</td>
                            <td>
                                @switch($t->status)
                                    @case('Menunggu Persetujuan')
                                        <span class="badge bg-secondary">Menunggu</span>
                                        @break
                                    @case('Dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                        @break
                                    @case('Dikembalikan')
                                        <span class="badge bg-success">Dikembalikan</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-muted">Tidak Diketahui</span>
                                @endswitch
                            </td>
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
