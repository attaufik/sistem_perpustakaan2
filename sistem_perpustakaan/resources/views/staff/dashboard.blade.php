@extends('layouts.app')

@section('content')
{{-- ================= FLOATING LOGOUT BUTTON ================= --}}
<form method="POST" action="{{ route('logout') }}" class="fixed top-6 right-6 z-50">
    @csrf
    <button type="submit"
        class="bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white font-semibold px-4 py-2 rounded-xl shadow-lg flex items-center gap-2 transition-all duration-300 hover:scale-105">
        <i class="bi bi-box-arrow-right text-lg"></i>
        Logout
    </button>
</form>

<style>
    body {
        background: #f5f7fa;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .dashboard-header h2 {
        font-weight: 700;
        color: #0d6efd;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border-top: 4px solid transparent;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.07);
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.9;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin-top: 5px;
    }

    .stat-label {
        color: #6c757d;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-buttons {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .btn-custom {
        border-radius: 10px;
        padding: 12px 28px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-custom svg {
        width: 20px;
        height: 20px;
    }

    .btn-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container py-5">

    {{-- Header --}}
    <div class="dashboard-header">
        <h2>
            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor"
                class="bi bi-speedometer2 text-primary" viewBox="0 0 16 16">
                <path
                    d="M8 4a.5.5 0 0 1 .5.5v4.707l3.182 3.182a.5.5 0 0 1-.707.707l-3.182-3.182V4.5A.5.5 0 0 1 8 4z" />
                <path fill-rule="evenodd"
                    d="M6.664 15.89A7 7 0 1 1 15.89 6.664a.5.5 0 0 1-.857.514A6 6 0 1 0 6.15 15.033a.5.5 0 0 1 .514.857z" />
            </svg>
            Dashboard Petugas
        </h2>

        <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary d-flex align-items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" width="18" height="18">
                <path
                    d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm4 8a4 4 0 0 0-8 0h8z" />
            </svg>
            Profil
        </a>
    </div>

    {{-- Statistik --}}
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card border-top border-primary">
                <div class="stat-icon text-primary">
                    📚
                </div>
                <div class="stat-value text-primary">{{ $booksCount }}</div>
                <div class="stat-label">Total Buku</div>
                <a href="{{ route('staff.books.index') }}" class="btn btn-sm btn-outline-primary mt-3">Lihat Buku</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card border-top border-success">
                <div class="stat-icon text-success">
                    👥
                </div>
                <div class="stat-value text-success">{{ $membersCount }}</div>
                <div class="stat-label">Anggota</div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card border-top border-danger">
                <div class="stat-icon text-danger">
                    🔁
                </div>
                <div class="stat-value text-danger">{{ $transactionsCount }}</div>
                <div class="stat-label">Total Transaksi</div>
                <a href="{{ route('staff.transactions.index') }}" class="btn btn-sm btn-outline-danger mt-3">Kelola</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card border-top border-warning">
                <div class="stat-icon text-warning">
                    ⚡
                </div>
                <div class="stat-value text-warning">{{ $activeTransactions }}</div>
                <div class="stat-label">Transaksi Aktif</div>
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="action-buttons">
        <a href="{{ route('staff.transactions.index') }}" class="btn btn-primary btn-custom">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                <path
                    d="M2 2a.5.5 0 0 1 .5.5v1.5A5.5 5.5 0 1 1 1 8a.5.5 0 0 1 1 0 4.5 4.5 0 1 0 8.865-1H8.5a.5.5 0 0 1 0-1h2.865a.5.5 0 0 1 .5.5v2.5a.5.5 0 0 1-1 0V8A5.5 5.5 0 1 1 2 3.5V2.5A.5.5 0 0 1 2 2z" />
            </svg>
            Kelola Transaksi
        </a>

        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary btn-custom">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-person-circle"
                viewBox="0 0 16 16">
                <path d="M11 10a2 2 0 1 0-4 0 2 2 0 0 0 4 0z" />
                <path fill-rule="evenodd"
                    d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8 7a7 7 0 0 0 0-14A7 7 0 0 0 8 15z" />
            </svg>
            Profil Petugas
        </a>
    </div>
</div>
@endsection
