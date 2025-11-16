@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100 py-10 px-6">
    <div class="max-w-7xl mx-auto bg-white rounded-2xl shadow-lg p-10 border border-blue-100">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-800 flex items-center gap-2">
                    <i class="bi bi-arrow-repeat"></i> Daftar Transaksi
                </h1>
                <p class="text-gray-500 mt-1">Kelola seluruh transaksi peminjaman dan pengembalian buku</p>
            </div>
            <a href="{{ route('admin.dashboard') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-md transition flex items-center gap-2">
                <i class="bi bi-house-door"></i> Kembali ke Dashboard
            </a>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        {{-- Form Tambah Transaksi (Admin/Petugas) --}}
        @role('admin|petugas')
        <form action="{{ route('admin.transactions.store') }}" method="POST" class="mb-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="font-semibold text-blue-700">Anggota</label>
                    <select name="user_id" class="form-select mt-1 w-full border-blue-200 rounded-lg shadow-sm focus:ring focus:ring-blue-100" required>
                        <option value="">-- Pilih Anggota --</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id }}">{{ $member->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="font-semibold text-blue-700">Buku</label>
                    <select name="book_id" class="form-select mt-1 w-full border-blue-200 rounded-lg shadow-sm focus:ring focus:ring-blue-100" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="bg-blue-600 text-white px-5 py-2 rounded-lg w-full hover:bg-blue-700 transition shadow-md">
                        Tambah Transaksi
                    </button>
                </div>
            </div>
        </form>
        @endrole

        {{-- Form Ajukan Peminjaman (Member) --}}
        @role('member')
        <form action="{{ route('admin.transactions.store') }}" method="POST" class="mb-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="md:col-span-2">
                    <label class="font-semibold text-blue-700">Pilih Buku</label>
                    <select name="book_id" class="form-select mt-1 w-full border-blue-200 rounded-lg shadow-sm focus:ring focus:ring-blue-100" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end">
                    <button class="bg-indigo-600 text-white px-5 py-2 rounded-lg w-full hover:bg-indigo-700 transition shadow-md">
                        Ajukan Pinjam
                    </button>
                </div>
            </div>
        </form>
        @endrole

        {{-- Daftar Transaksi --}}
        <div class="overflow-x-auto rounded-xl border border-blue-100 shadow-sm">
            <table class="min-w-full text-center text-gray-700">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="py-3 px-4">No</th>
                        <th class="py-3 px-4">Anggota</th>
                        <th class="py-3 px-4">Buku</th>
                        <th class="py-3 px-4">Tgl Pinjam</th>
                        <th class="py-3 px-4">Tgl Kembali</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $index => $t)
                        <tr class="border-b hover:bg-blue-50 transition">
                            <td class="py-3">{{ $index + 1 }}</td>
                            <td>{{ $t->user->name ?? '-' }}</td>
                            <td>{{ $t->book->judul ?? '-' }}</td>
                            <td>{{ $t->tanggal_pinjam ?? '-' }}</td>
                            <td>{{ $t->tanggal_kembali ?? '-' }}</td>
                            <td>
                                @if($t->status === 'Menunggu Persetujuan')
                                    <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-sm font-medium">{{ $t->status }}</span>
                                @elseif($t->status === 'Dipinjam')
                                    <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">{{ $t->status }}</span>
                                @elseif($t->status === 'Dikembalikan')
                                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">{{ $t->status }}</span>
                                @endif
                            </td>
                            <td class="space-x-2">
                                {{-- Setujui --}}
                                @if(auth()->user()->hasRole('admin|petugas') && $t->status === 'Menunggu Persetujuan')
                                    <form action="{{ route('admin.transactions.approve', $t->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg text-sm shadow">Setujui</button>
                                    </form>
                                @endif

                                {{-- Kembalikan --}}
                                @if($t->status === 'Dipinjam' && auth()->user()->hasRole('admin|petugas'))
                                    <form action="{{ route('admin.transactions.update', $t->id) }}" method="POST" class="inline">
                                        @csrf @method('PUT')
                                        <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm shadow">Kembalikan</button>
                                    </form>
                                @endif

                                {{-- Hapus --}}
                                @if(auth()->user()->hasRole('admin|petugas'))
                                    <form action="{{ route('admin.transactions.destroy', $t->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button onclick="return confirm('Yakin hapus transaksi ini?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm shadow">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-6 text-gray-500">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
