@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-100 py-10 px-6">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-lg p-10 border border-blue-100">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-10">
            <div>
                <h1 class="text-3xl font-extrabold text-blue-800 flex items-center gap-2">
                    <i class="bi bi-pencil-square"></i> Edit Kategori
                </h1>
                <p class="text-gray-500 mt-1">Perbarui informasi kategori yang sudah ada</p>
            </div>
        </div>

        {{-- Form Edit --}}
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-semibold mb-2">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ $category->nama_kategori }}"
                       class="w-full border border-blue-200 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Masukkan nama kategori..." required>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition flex items-center gap-2">
                    <i class="bi bi-save"></i> Update
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-5 py-2 rounded-lg shadow transition flex items-center gap-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
