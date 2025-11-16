@extends('layouts.app')

@section('content')
<h4 class="mb-3">✏️ Edit Buku</h4>

<form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="title" value="{{ $book->title }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>ISBN</label>
        <input type="text" name="isbn" value="{{ $book->isbn }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-control">
            @foreach(\App\Models\Category::all() as $cat)
                <option value="{{ $cat->id }}" {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Penulis</label>
        <input type="text" name="author" value="{{ $book->author }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stock" value="{{ $book->stock }}" class="form-control" min="0">
    </div>
    <div class="mb-3">
        <label>Ganti Cover Buku (opsional)</label>
        <input type="file" name="cover" class="form-control">
        @if($book->cover_path)
            <img src="{{ asset('storage/'.$book->cover_path) }}" width="100" class="mt-2">
        @endif
    </div>
    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ $book->description }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection
