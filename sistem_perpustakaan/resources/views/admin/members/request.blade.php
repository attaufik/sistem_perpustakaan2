@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>📚 Ajukan Peminjaman Buku</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('transactions.request') }}" method="POST" class="mt-3">
        @csrf
        <div class="mb-3">
            <label for="book_id" class="form-label">Pilih Buku</label>
            <select name="book_id" id="book_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                @foreach(\App\Models\Book::all() as $book)
                    <option value="{{ $book->id }}">{{ $book->judul }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Ajukan Pinjam</button>
    </form>
</div>
@endsection
