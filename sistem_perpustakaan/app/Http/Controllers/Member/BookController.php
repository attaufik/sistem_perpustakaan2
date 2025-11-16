<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    // 📖 Daftar semua buku
    public function index()
    {
        $books = Book::orderBy('judul')->get();
        $userTransactions = Transaction::where('user_id', Auth::id())->get();

        return view('member.books.index', compact('books', 'userTransactions'));
    }

    // 📨 Ajukan pinjam buku
    public function borrow(Book $book)
    {
        // Cegah duplikat pengajuan untuk buku yang sama
        $existing = Transaction::where('user_id', Auth::id())
            ->where('book_id', $book->id)
            ->whereIn('status', ['Menunggu Persetujuan', 'Dipinjam'])
            ->exists();

        if ($existing) {
            return back()->with('error', 'Kamu sudah mengajukan atau meminjam buku ini.');
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'status' => 'Menunggu Persetujuan',
        ]);

        return back()->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan petugas.');
    }
}
