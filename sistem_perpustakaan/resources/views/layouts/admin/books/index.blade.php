@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>📚 Daftar Buku</h4>
    @role('admin|petugas')
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Buku</a>
    @endrole
</div>

<table class="table table-striped align-middle">
    <thead>
        <tr>
            <th>Judul</th>
            <th>ISBN</th>
            <th>Kategori</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($books as $book)
        <tr>
            <td>{{ $book->title }}</td>
            <td>{{ $book->isbn }}</td>
            <td>{{ $book->category->name ?? '-' }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->stock }}</td>
            <td>
                @role('admin|petugas')
                    <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus buku ini?')">Hapus</button>
                    </form>
                @endrole

                @role('mahasiswa')
                    <form action="{{ route('transactions.store') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        <button class="btn btn-sm btn-success">Pinjam</button>
                    </form>
                @endrole
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada data buku.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $books->links() }}
@endsection
