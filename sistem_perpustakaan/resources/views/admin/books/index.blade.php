@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-blue-50 to-white py-10">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-bold text-indigo-700 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         fill="none" viewBox="0 0 24 24" stroke-width="1.5" 
                         stroke="currentColor" class="w-8 h-8 text-indigo-600">
                        <path stroke-linecap="round" stroke-linejoin="round" 
                              d="M12 6v12m6-6H6" />
                    </svg>
                    Daftar Buku
                </h1>
                <p class="text-gray-600 mt-2">Kelola koleksi buku perpustakaan digital Anda.</p>
            </div>

            <a href="{{ route('admin.books.create') }}" 
               class="mt-4 md:mt-0 inline-flex items-center bg-indigo-600 text-white px-5 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" 
                     stroke="currentColor" class="w-5 h-5 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Tambah Buku
            </a>
        </div>

        {{-- Ilustrasi dan Info --}}
        <div class="grid md:grid-cols-2 gap-10 items-center bg-gradient-to-r from-indigo-100 to-blue-50 rounded-2xl shadow-lg p-8 mb-10">
            <div>
                <h2 class="text-2xl font-semibold text-indigo-700 mb-2">Kelola Koleksi Buku</h2>
                <p class="text-gray-600">
                    Anda dapat menambah, mengedit, dan menghapus data buku yang tersedia dalam sistem perpustakaan digital ini.
                </p>
            </div>
            <div class="flex justify-center">
                {{-- SVG Illustration --}}
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" 
                     class="w-72 text-indigo-500 drop-shadow-md">
                    <path fill="currentColor" 
                          d="M320 32C238.8 32 171.3 86.6 153.3 160h-58.7C38.8 160 0 198.8 0 248v144c0 49.2 38.8 88 94.6 88h450.8c55.8 0 94.6-38.8 94.6-88V248c0-49.2-38.8-88-94.6-88h-58.7C468.7 86.6 401.2 32 320 32zM160 256c0-8.8 7.2-16 16-16h80v96H176c-8.8 0-16-7.2-16-16v-64zm144 80V240h32v96h-32zm96 0v-96h80c8.8 0 16 7.2 16 16v64c0 8.8-7.2 16-16 16h-80z"/>
                </svg>
            </div>
        </div>

        {{-- Pesan sukses --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6 shadow">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel Daftar Buku --}}
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-indigo-600 text-white uppercase text-xs">
                    <tr>
                        <th class="py-3 px-4 text-left">No</th>
                        <th class="py-3 px-4 text-center">Cover</th>
                        <th class="py-3 px-4 text-left">Judul</th>
                        <th class="py-3 px-4 text-left">Penulis</th>
                        <th class="py-3 px-4 text-left">Penerbit</th>
                        <th class="py-3 px-4 text-center">Tahun</th>
                        <th class="py-3 px-4 text-left">Kategori</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $index => $book)
                        <tr class="border-b hover:bg-blue-50 transition">
                            <td class="py-3 px-4">{{ $index + 1 }}</td>
                            <td class="py-3 px-4 text-center">
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" 
                                         alt="Cover Buku" 
                                         class="w-16 h-20 mx-auto object-cover rounded-md shadow">
                                @else
                                    <span class="text-gray-400 italic">Tidak ada cover</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 font-medium text-gray-800">{{ $book->judul }}</td>
                            <td class="py-3 px-4">{{ $book->penulis }}</td>
                            <td class="py-3 px-4">{{ $book->penerbit }}</td>
                            <td class="py-3 px-4 text-center">{{ $book->tahun_terbit }}</td>
                            <td class="py-3 px-4">{{ $book->category?->nama_kategori ?? '-' }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" 
                                       class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md shadow">
                                        ✏️
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md shadow">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-6 text-gray-500 italic">
                                Belum ada buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol kembali --}}
        <div class="mt-8 text-center">
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium">
                <svg xmlns="http://www.w3.org/2000/svg" 
                     fill="none" viewBox="0 0 24 24" stroke-width="1.5" 
                     stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" 
                          d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
                Kembali ke Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
