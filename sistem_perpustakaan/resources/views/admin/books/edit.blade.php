@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-gradient-to-br from-indigo-100 via-white to-purple-100 py-10">
    {{-- SVG Background Dekoratif --}}
    <svg class="absolute top-0 left-0 w-full h-64 text-indigo-200 opacity-50" 
         viewBox="0 0 1440 320" 
         xmlns="http://www.w3.org/2000/svg">
        <path fill="currentColor" d="M0,64L80,80C160,96,320,128,480,154.7C640,181,800,203,960,181.3C1120,160,1280,96,1360,64L1440,32V320H1360C1280,320,1120,320,960,320C800,320,640,320,480,320C320,320,160,320,80,320H0Z"/>
    </svg>

    <div class="relative z-10 max-w-3xl mx-auto bg-white/70 backdrop-blur-xl shadow-xl rounded-3xl p-8 border border-indigo-100">
        <h1 class="text-3xl font-bold text-indigo-700 mb-6 flex items-center">
            <svg class="w-8 h-8 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/>
            </svg>
            ✏️ Edit Buku
        </h1>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc pl-6">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Edit Buku --}}
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Judul</label>
                <input type="text" name="judul" value="{{ $book->judul }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Penulis</label>
                <input type="text" name="penulis" value="{{ $book->penulis }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Penerbit</label>
                <input type="text" name="penerbit" value="{{ $book->penerbit }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <select name="category_id" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-400 focus:outline-none">
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Cover Buku (opsional)</label>
                <input type="file" name="cover" class="w-full border border-gray-300 rounded-xl px-4 py-2 bg-gray-50">
            </div>

            @if($book->cover)
                <div class="mt-2">
                    <p class="text-gray-700 text-sm">Cover saat ini:</p>
                    <img src="{{ asset('storage/' . $book->cover) }}" width="120" class="rounded-lg border shadow-sm mt-1">
                </div>
            @endif

            <div class="flex justify-between pt-6">
                <a href="{{ route('admin.books.index') }}" 
                   class="px-5 py-2.5 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium rounded-xl transition">
                    ⬅ Kembali
                </a>
                <button class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-xl shadow transition">
                    💾 Update Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
