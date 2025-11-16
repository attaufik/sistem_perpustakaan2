@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-gradient-to-br from-blue-100 via-white to-cyan-100 py-12">

    {{-- Background SVG Dekoratif --}}
    <svg class="absolute top-0 left-0 w-full h-64 text-blue-200 opacity-60"
        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="currentColor"
            d="M0,128L60,117.3C120,107,240,85,360,96C480,107,600,149,720,144C840,139,960,85,1080,80C1200,75,1320,117,1380,138.7L1440,160V0H1380C1320,0,1200,0,1080,0C960,0,840,0,720,0C600,0,480,0,360,0C240,0,120,0,60,0H0Z" />
    </svg>

    {{-- Kontainer Utama --}}
    <div class="relative z-10 max-w-6xl mx-auto bg-white/70 backdrop-blur-2xl shadow-2xl rounded-3xl p-10 border border-blue-100">
        
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">
            <h1 class="text-4xl font-extrabold text-blue-700 flex items-center gap-2">
                👥 Daftar Anggota
            </h1>
            <a href="{{ route('admin.members.create') }}"
                class="px-5 py-3 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-2xl shadow-md transition-all duration-200">
                ➕ Tambah Anggota
            </a>
        </div>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
        <div class="bg-blue-100 text-blue-800 px-5 py-3 rounded-lg mb-6 border border-blue-300 shadow-sm">
            ✅ {{ session('success') }}
        </div>
        @endif

        {{-- Tabel Data --}}
        <div class="overflow-hidden rounded-2xl shadow-lg border border-blue-100 bg-white/80">
            <table class="min-w-full text-gray-700">
                <thead class="bg-blue-600 text-white uppercase text-sm tracking-wide">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Nama</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-100">
                    @forelse($members as $index => $m)
                        <tr class="hover:bg-blue-50 transition-all duration-150">
                            <td class="px-6 py-3 font-semibold text-gray-800">{{ $index + 1 }}</td>
                            <td class="px-6 py-3">{{ $m->name }}</td>
                            <td class="px-6 py-3">{{ $m->email }}</td>
                            <td class="px-6 py-3">
                                @if($m->status)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-700 font-medium">
                                        🟢 Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-gray-200 text-gray-600 font-medium">
                                        ⚪ Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-3 text-center space-x-2">
                                <a href="{{ route('admin.members.show', $m->id) }}"
                                    class="inline-flex items-center px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-xl text-sm shadow transition">
                                    👁️ Lihat
                                </a>
                                <form action="{{ route('admin.members.destroy', $m->id) }}" method="POST" class="inline-block"
                                    onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="inline-flex items-center px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm shadow transition">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 italic">
                                Belum ada anggota terdaftar
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-8 flex justify-end">
            <a href="{{ route('dashboard') }}"
                class="inline-flex items-center gap-2 px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-xl shadow transition-all duration-200">
                ⬅ Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
