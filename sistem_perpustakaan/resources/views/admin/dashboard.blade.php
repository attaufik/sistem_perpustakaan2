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

<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100 py-12 px-6">
    <div class="max-w-7xl mx-auto space-y-16">

        {{-- ================= HEADER ================= --}}
        <header class="text-center space-y-6">
            <h1 class="text-5xl font-extrabold text-blue-900 flex justify-center items-center gap-3 tracking-tight">
                <i class="bi bi-speedometer2 text-blue-600"></i>
                Dashboard Admin
            </h1>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                Kelola seluruh aktivitas perpustakaan digital dengan mudah, cepat, dan efisien.
            </p>

            {{-- Inline SVG Library Illustration --}}
            <div class="flex justify-center mt-8">
                <div class="w-72 md:w-80 drop-shadow-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500">
                        <rect x="0" y="0" width="500" height="500" fill="none"/>
                        <g>
                            <path d="M80 400 L80 100 Q80 80 100 80 L400 80 Q420 80 420 100 L420 400 Q420 420 400 420 L100 420 Q80 420 80 400Z" fill="#f9fafb" stroke="#c7d2fe" stroke-width="3"/>
                            <rect x="130" y="130" width="50" height="240" rx="6" fill="#93c5fd"/>
                            <rect x="200" y="130" width="50" height="240" rx="6" fill="#60a5fa"/>
                            <rect x="270" y="130" width="50" height="240" rx="6" fill="#3b82f6"/>
                            <rect x="340" y="130" width="50" height="240" rx="6" fill="#2563eb"/>
                            <circle cx="250" cy="400" r="6" fill="#3b82f6"/>
                            <text x="50%" y="470" font-size="18" text-anchor="middle" fill="#1e3a8a" font-weight="600">
                                Perpustakaan Digital
                            </text>
                        </g>
                    </svg>
                </div>
            </div>
        </header>

        {{-- ================= STATISTIK KARTU ================= --}}
        <section>
            <h2 class="text-3xl font-bold text-blue-800 mb-8 flex items-center gap-3">
                <i class="bi bi-bar-chart-line-fill"></i> Statistik Perpustakaan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Buku --}}
                <div class="backdrop-blur-lg bg-white/80 border border-blue-100 rounded-3xl p-6 text-center shadow-lg hover:shadow-2xl transition">
                    <div class="text-6xl text-blue-600 mb-3"><i class="bi bi-book-half"></i></div>
                    <h6 class="text-gray-500 font-semibold">Total Buku</h6>
                    <h2 class="text-3xl font-bold text-blue-800 mt-1">{{ $booksCount }}</h2>
                    <a href="{{ route('admin.books.index') }}"
                       class="mt-5 inline-block bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                        Kelola Buku
                    </a>
                </div>

                {{-- Anggota --}}
                <div class="backdrop-blur-lg bg-white/80 border border-blue-100 rounded-3xl p-6 text-center shadow-lg hover:shadow-2xl transition">
                    <div class="text-6xl text-blue-500 mb-3"><i class="bi bi-people-fill"></i></div>
                    <h6 class="text-gray-500 font-semibold">Total Anggota</h6>
                    <h2 class="text-3xl font-bold text-blue-700 mt-1">{{ $membersCount }}</h2>
                    <a href="{{ route('admin.members.index') }}"
                       class="mt-5 inline-block bg-blue-500 text-white px-5 py-2.5 rounded-lg hover:bg-blue-600 transition">
                        Lihat Anggota
                    </a>
                </div>

                {{-- Petugas --}}
                <div class="backdrop-blur-lg bg-white/80 border border-blue-100 rounded-3xl p-6 text-center shadow-lg hover:shadow-2xl transition">
                    <div class="text-6xl text-indigo-500 mb-3"><i class="bi bi-person-badge"></i></div>
                    <h6 class="text-gray-500 font-semibold">Total Petugas</h6>
                    <h2 class="text-3xl font-bold text-indigo-700 mt-1">{{ $staffCount }}</h2>
                    <a href="{{ route('admin.staff.index') }}"
                       class="mt-5 inline-block bg-indigo-600 text-white px-5 py-2.5 rounded-lg hover:bg-indigo-700 transition">
                        Lihat Staff
                    </a>
                </div>

                {{-- Transaksi --}}
                <div class="backdrop-blur-lg bg-white/80 border border-blue-100 rounded-3xl p-6 text-center shadow-lg hover:shadow-2xl transition">
                    <div class="text-6xl text-blue-400 mb-3"><i class="bi bi-arrow-repeat"></i></div>
                    <h6 class="text-gray-500 font-semibold">Transaksi Aktif</h6>
                    <h2 class="text-3xl font-bold text-blue-600 mt-1">{{ $activeTransactions }}</h2>
                    <a href="{{ route('admin.transactions.index') }}"
                       class="mt-5 inline-block bg-blue-400 text-white px-5 py-2.5 rounded-lg hover:bg-blue-500 transition">
                        Lihat Transaksi
                    </a>
                </div>
            </div>
        </section>

        {{-- ================= GRAFIK ================= --}}
        <section>
            <div class="bg-white/90 backdrop-blur-md rounded-3xl shadow-xl p-10 border border-blue-100">
                <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-3">
                    <h4 class="text-2xl font-bold text-blue-700 flex items-center gap-2">
                        <i class="bi bi-graph-up-arrow"></i> Statistik Transaksi Bulanan
                    </h4>
                    <button id="refreshChart"
                            class="bg-blue-50 text-blue-600 px-4 py-2 rounded-lg border border-blue-200 hover:bg-blue-100 flex items-center gap-2 font-medium">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
                <canvas id="transactionsChart" class="w-full h-[400px]"></canvas>
            </div>
        </section>

        {{-- ================= NAVIGASI CEPAT ================= --}}
        <section>
            <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-3xl shadow-2xl p-10 text-center text-white">
                <h4 class="text-3xl font-bold mb-10 flex justify-center items-center gap-3">
                    <i class="bi bi-grid-1x2-fill"></i> Navigasi Cepat
                </h4>
                <div class="flex flex-wrap justify-center gap-5">
                    <a href="{{ route('admin.categories.index') }}"
                       class="bg-white text-blue-700 font-semibold px-6 py-3 rounded-xl shadow hover:bg-blue-50 flex items-center gap-2">
                        <i class="bi bi-folder2-open"></i> Kategori
                    </a>
                    <a href="{{ route('admin.books.index') }}"
                       class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-xl shadow hover:bg-blue-50 flex items-center gap-2">
                        <i class="bi bi-book"></i> Buku
                    </a>
                    <a href="{{ route('admin.transactions.index') }}"
                       class="bg-white text-indigo-600 font-semibold px-6 py-3 rounded-xl shadow hover:bg-indigo-50 flex items-center gap-2">
                        <i class="bi bi-arrow-repeat"></i> Transaksi
                    </a>
                    <a href="{{ route('admin.members.index') }}"
                       class="bg-white text-blue-500 font-semibold px-6 py-3 rounded-xl shadow hover:bg-blue-50 flex items-center gap-2">
                        <i class="bi bi-people"></i> Anggota
                    </a>
                    <a href="{{ route('admin.staff.index') }}"
                       class="bg-white text-blue-400 font-semibold px-6 py-3 rounded-xl shadow hover:bg-blue-50 flex items-center gap-2">
                        <i class="bi bi-person-badge-fill"></i> Staff
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    const ctx = document.getElementById('transactionsChart').getContext('2d');
    const months = @json($months);
    const borrowedData = @json($borrowedCounts);
    const returnedData = @json($returnedCounts);

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    label: 'Dipinjam',
                    data: borrowedData,
                    borderColor: '#3B82F6',
                    backgroundColor: 'rgba(59,130,246,0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                },
                {
                    label: 'Dikembalikan',
                    data: returnedData,
                    borderColor: '#6366F1',
                    backgroundColor: 'rgba(99,102,241,0.15)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                }
            ]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'top', labels: { color: '#1e3a8a', font: { size: 14, weight: '600' } } },
            },
            scales: {
                y: { beginAtZero: true, ticks: { color: '#1e40af' } },
                x: { ticks: { color: '#1e40af' } }
            }
        }
    });

    document.getElementById('refreshChart').addEventListener('click', async () => {
        try {
            const res = await fetch('/api/transaction-stats');
            const data = await res.json();
            chart.data.labels = data.months;
            chart.data.datasets[0].data = data.borrowed;
            chart.data.datasets[1].data = data.returned;
            chart.update();
        } catch {
            alert('❌ Gagal memperbarui grafik!');
        }
    });
});
</script>
@endsection
