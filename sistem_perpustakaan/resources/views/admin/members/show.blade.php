@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-gradient-to-br from-blue-100 via-white to-cyan-100 py-12">

    {{-- Background dekoratif --}}
    <svg class="absolute top-0 left-0 w-full h-64 text-blue-200 opacity-60"
        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
        <path fill="currentColor"
            d="M0,128L80,138.7C160,149,320,171,480,176C640,181,800,171,960,149.3C1120,128,1280,96,1360,80L1440,64V0H1360C1280,0,1120,0,960,0C800,0,640,0,480,0C320,0,160,0,80,0H0Z" />
    </svg>

    <div class="relative z-10 max-w-5xl mx-auto bg-white/70 backdrop-blur-2xl shadow-2xl rounded-3xl p-10 border border-blue-100">

        {{-- Judul --}}
        <div class="flex flex-col sm:flex-row justify-between items-center mb-8">
            <h1 class="text-4xl font-extrabold text-blue-700 flex items-center gap-2">
                👤 Detail Anggota
            </h1>
            <a href="{{ route('admin.members.index') }}"
                class="px-5 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-xl shadow transition-all duration-200">
                ⬅ Kembali
            </a>
        </div>

        {{-- Data Anggota --}}
        <div class="bg-white/90 rounded-2xl shadow-md border border-blue-100 p-6 mb-8">
            <h2 class="text-2xl font-bold text-blue-700 mb-4">{{ $member->name }}</h2>
            <div class="space-y-2 text-gray-700">
                <p><strong>Email:</strong> {{ $member->email }}</p>
                <p><strong>Dibuat pada:</strong> {{ $member->created_at->format('d M Y, H:i') }}</p>
                <p><strong>Role:</strong> 
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 rounded-lg font-medium">
                        {{ $member->roles->pluck('name')->implode(', ') }}
                    </span>
                </p>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <h3 class="text-2xl font-bold text-blue-700 mb-4 flex items-center gap-2">
            📚 Riwayat Transaksi
        </h3>

        <div class="overflow-hidden rounded-2xl shadow-md border border-blue-100 bg-white/80">
            <table class="min-w-full text-gray-700">
                <thead class="bg-blue-600 text-white uppercase text-sm tracking-wide">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Judul Buku</th>
                        <th class="px-6 py-3">Tanggal Pinjam</th>
                        <th class="px-6 py-3">Tanggal Kembali</th>
                        <th class="px-6 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-100">
                    @forelse($transactions as $index => $trx)
                        <tr class="hover:bg-blue-50 transition-all duration-150">
                            <td class="px-6 py-3 font-medium text-gray-800">{{ $index + 1 }}</td>
                            <td class="px-6 py-3">{{ $trx->book->judul ?? '-' }}</td>
                            <td class="px-6 py-3">{{ $trx->tanggal_pinjam }}</td>
                            <td class="px-6 py-3">{{ $trx->tanggal_kembali ?? '-' }}</td>
                            <td class="px-6 py-3 text-center">
                                @if($trx->status == 'Dipinjam')
                                    <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-700 font-medium">
                                        ⏳ {{ $trx->status }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 text-sm rounded-full bg-green-100 text-green-700 font-medium">
                                        ✅ {{ $trx->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-gray-500 italic">
                                Belum ada transaksi
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
