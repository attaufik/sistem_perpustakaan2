@extends('layouts.app')

@section('content')
@if(request('verified') == 1)
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Selamat!</strong> Email Anda telah berhasil diverifikasi. Selamat datang di Sistem Perpustakaan!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="container py-4">
    <h3 class="fw-bold mb-4 text-center">📊 Dashboard Admin Perpustakaan</h3>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4 bg-light">
                <h6 class="text-secondary">Total Buku</h6>
                <h2 class="fw-bold text-primary">{{ $booksCount }}</h2>
                <a href="{{ route('admin.books.index') }}" class="btn btn-outline-primary mt-3">Kelola Buku</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4 bg-light">
                <h6 class="text-secondary">Total Anggota</h6>
                <h2 class="fw-bold text-success">{{ $membersCount }}</h2>
                <a href="{{ route('admin.members.index') }}" class="btn btn-outline-success mt-3">Lihat Anggota</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4 bg-light">
                <h6 class="text-secondary">Total Transaksi</h6>
                <h2 class="fw-bold text-danger">{{ $transactionsCount }}</h2>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-danger mt-3">Kelola Transaksi</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-4 bg-light">
                <h6 class="text-secondary">Transaksi Aktif</h6>
                <h2 class="fw-bold text-warning">{{ $activeTransactions }}</h2>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-outline-warning mt-3">Lihat Aktif</a>
            </div>
        </div>
    </div>

    {{-- Tombol cepat --}}
    <div class="d-flex gap-3 mb-4 flex-wrap">
        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-primary">👥 Lihat Anggota</a>
        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-info">🧑‍💼 Lihat Staff</a>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">⚙️ Profil Admin</a>
        <a href="{{ route('member.dashboard') }}" class="btn btn-outline-success">📚 Dashboard Anggota</a>
    </div>

    {{-- Grafik transaksi --}}
    <div class="card shadow-sm border-0 p-4 bg-white mb-4">
        <h5 class="fw-bold mb-3">📈 Grafik Transaksi Bulanan (12 bulan terakhir)</h5>
        <p class="text-muted">Grafik menampilkan jumlah transaksi <em>Dipinjam</em> dan <em>Dikembalikan</em> per bulan.</p>

        <div class="chart-container" style="position: relative; height:400px;">
            <canvas id="transactionsChart"></canvas>
        </div>
    </div>

    {{-- Navigasi cepat --}}
    <div class="card shadow-sm border-0 p-4 bg-white">
        <h5 class="fw-bold mb-3">📁 Navigasi Cepat</h5>
        <p class="text-muted">Gunakan menu di bawah untuk mengelola data:</p>

        <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">📂 Kelola Kategori</a>
            <a href="{{ route('admin.books.index') }}" class="btn btn-success">📚 Kelola Buku</a>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-warning text-white">🔁 Kelola Transaksi</a>
            <a href="{{ route('admin.members.index') }}" class="btn btn-info text-white">👥 Lihat Anggota</a>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-info">🧑‍💼 Lihat Staff</a>
            <a href="{{ route('profile.edit') }}" class="btn btn-secondary">👤 Profil Admin</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-dark">📄 Laporan Transaksi</a>
            <a href="{{ route('member.dashboard') }}" class="btn btn-outline-success">📚 Dashboard Anggota</a>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const labels = @json($months);
        const borrowedData = @json($borrowedCounts);
        const returnedData = @json($returnedCounts);

        const ctx = document.getElementById('transactionsChart').getContext('2d');
        function createGradient(ctx, height) {
            const g = ctx.createLinearGradient(0, 0, 0, height);
            g.addColorStop(0, 'rgba(54, 162, 235, 0.35)');
            g.addColorStop(1, 'rgba(54, 162, 235, 0.05)');
            return g;
        }

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Dipinjam',
                        data: borrowedData,
                        borderWidth: 2,
                        borderColor: '#f59e0b',
                        backgroundColor: createGradient(ctx, 400),
                        tension: 0.3,
                        pointRadius: 4,
                    },
                    {
                        label: 'Dikembalikan',
                        data: returnedData,
                        borderWidth: 2,
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(22,163,74,0.08)',
                        tension: 0.3,
                        pointRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: { enabled: true }
                },
                scales: { y: { beginAtZero: true } }
            }
        });
    })();
</script>
@endsection
