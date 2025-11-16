<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital | {{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <header class="flex justify-between items-center px-8 py-4 bg-white shadow-md">
        <h1 class="text-2xl font-bold text-indigo-700 flex items-center gap-2">
            <!-- Book icon -->
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12m8-12v12M4 6v12m8-12H4m8 0h8"/>
            </svg>
            Perpustakaan Digital
        </h1>

        <nav class="space-x-4">
            <a href="#fitur" class="text-gray-700 hover:text-indigo-600">Fitur</a>
            <a href="#koleksi" class="text-gray-700 hover:text-indigo-600">Koleksi</a>
            <a href="#kontak" class="text-gray-700 hover:text-indigo-600">Kontak</a>
        </nav>

        <div class="space-x-3">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </header>

    <!-- Hero Section -->
    <section class="flex flex-col md:flex-row items-center justify-between px-10 py-20 bg-gradient-to-r from-indigo-100 to-blue-50">
        <div class="max-w-xl">
            <h2 class="text-4xl font-extrabold text-indigo-700 leading-tight mb-4">
                Jelajahi Dunia Pengetahuan <br> di Ujung Jari Anda
            </h2>
            <p class="text-gray-600 mb-6">
                Akses ribuan buku, artikel, dan jurnal secara online. Perpustakaan digital kami hadir untuk memudahkan Anda dalam belajar dan mencari referensi terbaik.
            </p>
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-6 py-3 rounded-xl shadow hover:bg-indigo-700 transition">Mulai Sekarang</a>
        </div>
        <div class="mt-10 md:mt-0">
            <img src="https://cdn.dribbble.com/users/1816164/screenshots/15602791/media/1f0f7e2188c2dfd226bb3cf35ec004e0.png" 
                 alt="Library Illustration" 
                 class="w-[500px] rounded-2xl shadow-lg">
        </div>
    </section>

    <!-- Fitur -->
    <section id="fitur" class="py-20 bg-white">
        <h3 class="text-3xl font-bold text-center text-indigo-700 mb-12">Fitur Unggulan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-6xl mx-auto px-8">
            <div class="bg-indigo-50 p-8 rounded-2xl text-center shadow hover:shadow-lg transition">
                <!-- Library icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19h16M4 5h16M4 9h16M4 14h16" />
                </svg>
                <h4 class="text-xl font-semibold mb-2">Koleksi Lengkap</h4>
                <p class="text-gray-600">Temukan ribuan buku, jurnal, dan e-book dari berbagai bidang ilmu.</p>
            </div>

            <div class="bg-indigo-50 p-8 rounded-2xl text-center shadow hover:shadow-lg transition">
                <!-- Scan icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/>
                </svg>
                <h4 class="text-xl font-semibold mb-2">Peminjaman Cepat</h4>
                <p class="text-gray-600">Proses peminjaman buku jadi mudah, cepat, dan tanpa antrian.</p>
            </div>

            <div class="bg-indigo-50 p-8 rounded-2xl text-center shadow hover:shadow-lg transition">
                <!-- Users icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-indigo-600 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87M16 3.13a4 4 0 110 7.75M8 3.13a4 4 0 110 7.75" />
                </svg>
                <h4 class="text-xl font-semibold mb-2">Komunitas Pembaca</h4>
                <p class="text-gray-600">Bergabung dengan ribuan anggota yang gemar membaca dan berdiskusi.</p>
            </div>
        </div>
    </section>

    <!-- Koleksi -->
    <section id="koleksi" class="py-20 bg-indigo-50">
        <h3 class="text-3xl font-bold text-center text-indigo-700 mb-12">Koleksi Populer</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto px-8">
            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" alt="Book 1" class="rounded-xl mb-4">
                <h4 class="font-semibold text-lg">Pemrograman Web Modern</h4>
                <p class="text-gray-600 text-sm mt-2">Belajar HTML, CSS, dan JavaScript dengan pendekatan praktis.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794" alt="Book 2" class="rounded-xl mb-4">
                <h4 class="font-semibold text-lg">Data Science untuk Pemula</h4>
                <p class="text-gray-600 text-sm mt-2">Panduan komprehensif memahami data dan analitik modern.</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1553729459-efe14ef6055d" alt="Book 3" class="rounded-xl mb-4">
                <h4 class="font-semibold text-lg">Kecerdasan Buatan Dasar</h4>
                <p class="text-gray-600 text-sm mt-2">Pelajari konsep AI dan penerapannya di dunia nyata.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak" class="bg-gray-900 text-gray-200 py-10 text-center">
        <h4 class="text-lg font-semibold mb-2">Perpustakaan Digital</h4>
        <p class="text-gray-400 mb-4">© {{ date('Y') }} - Semua Hak Dilindungi</p>
        <div class="flex justify-center gap-6">
            <!-- Simple social icons -->
            <svg class="w-6 h-6 hover:text-white cursor-pointer" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 10-11 9.95V15h-2v-3h2v-2c0-2 1.2-3 3-3 .9 0 1.8.16 1.8.16v2h-1c-1 0-1.3.6-1.3 1.2v1.6h2.5l-.4 3h-2.1v6.95A10 10 0 0022 12z"/></svg>
            <svg class="w-6 h-6 hover:text-white cursor-pointer" fill="currentColor" viewBox="0 0 24 24"><path d="M7.5 2C4.4 2 2 4.4 2 7.5v9C2 19.6 4.4 22 7.5 22h9c3.1 0 5.5-2.4 5.5-5.5v-9C22 4.4 19.6 2 16.5 2h-9zM12 8a4 4 0 110 8 4 4 0 010-8zm6.4-.9a.9.9 0 110 1.8.9.9 0 010-1.8z"/></svg>
            <svg class="w-6 h-6 hover:text-white cursor-pointer" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16v16H4z"/><path d="M22 6l-10 7L2 6"/></svg>
        </div>
    </footer>

</body>
</html>
