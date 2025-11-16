@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100 py-12 px-6">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-lg p-8 border border-indigo-100 relative overflow-hidden">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-10 relative z-10">
            <div class="text-center sm:text-left mb-6 sm:mb-0">
                <h1 class="text-3xl font-extrabold text-indigo-800 flex items-center gap-2">
                    <i class="bi bi-person-badge-fill text-blue-600"></i> Daftar Petugas
                </h1>
                <p class="text-gray-500 mt-1">Kelola petugas perpustakaan yang aktif</p>
            </div>

            <div class="flex flex-wrap justify-center sm:justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" 
                   class="bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-4 py-2 rounded-lg shadow-sm flex items-center gap-2 transition">
                    🏠 Dashboard
                </a>
                <a href="{{ route('admin.staff.create') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow flex items-center gap-2 transition">
                    <i class="bi bi-plus-circle"></i> Tambah Petugas
                </a>
                <a href="{{ route('admin.members.index') }}" 
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow flex items-center gap-2 transition">
                    <i class="bi bi-people"></i> Lihat Anggota
                </a>
            </div>
        </div>

        {{-- SVG Dekoratif --}}
        <div class="absolute top-0 right-0 opacity-20 z-0 hidden md:block">
            <svg width="260" height="260" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg">
                <circle cx="200" cy="200" r="180" fill="#dbeafe"/>
                <rect x="150" y="150" width="100" height="100" rx="15" fill="#3b82f6"/>
                <rect x="175" y="175" width="50" height="10" rx="3" fill="#60a5fa"/>
                <circle cx="200" cy="130" r="30" fill="#93c5fd"/>
                <circle cx="100" cy="100" r="8" fill="#2563eb"/>
                <circle cx="300" cy="80" r="10" fill="#1e40af"/>
                <circle cx="320" cy="280" r="12" fill="#60a5fa"/>
                <circle cx="80" cy="300" r="6" fill="#3b82f6"/>
            </svg>
        </div>

        {{-- Alert --}}
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 z-10 relative">
                <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 z-10 relative">
                <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Tabel --}}
        <div class="overflow-x-auto relative z-10">
            <table class="min-w-full border border-indigo-100 rounded-lg overflow-hidden">
                <thead class="bg-indigo-600 text-white text-sm uppercase">
                    <tr>
                        <th class="py-3 px-4 text-left">No</th>
                        <th class="py-3 px-4 text-left">Nama</th>
                        <th class="py-3 px-4 text-left">Email</th>
                        <th class="py-3 px-4 text-left">Tanggal Bergabung</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-indigo-50 text-gray-700">
                    @forelse($staffs as $index => $staff)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="py-3 px-4 font-semibold text-indigo-700">{{ $index + 1 }}</td>
                            <td class="py-3 px-4">{{ $staff->name }}</td>
                            <td class="py-3 px-4">{{ $staff->email }}</td>
                            <td class="py-3 px-4">{{ $staff->created_at->format('d M Y') }}</td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.staff.show', $staff->id) }}" 
                                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-1 rounded-lg text-sm font-medium transition flex items-center gap-1">
                                       <i class="bi bi-eye"></i> Lihat
                                    </a>
                                    <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('Hapus petugas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded-lg text-sm font-medium transition flex items-center gap-1">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 italic">
                                Belum ada petugas terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
