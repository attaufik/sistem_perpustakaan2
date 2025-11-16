<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    // 🔹 Dashboard Anggota
    public function dashboard()
    {
        $user = Auth::user();

        // Hitung statistik
        $totalBorrowed = Transaction::where('user_id', $user->id)->count();
        $activeBorrow = Transaction::where('user_id', $user->id)->where('status', 'Dipinjam')->count();
        $returnedBorrow = Transaction::where('user_id', $user->id)->where('status', 'Dikembalikan')->count();

        // Ambil semua transaksi user
        $transactions = Transaction::with('book')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('member.dashboard', compact('totalBorrowed', 'activeBorrow', 'returnedBorrow', 'transactions'));
    }

    // 🔹 Menampilkan daftar buku
    public function index()
    {
        $books = \App\Models\Book::orderBy('judul')->get();
        $transactions = Transaction::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();

        return view('member.books.index', compact('books', 'transactions'));
    }

    // 🔹 Ajukan peminjaman
    public function store()
    {
        request()->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        Transaction::create([
            'user_id' => Auth::id(),
            'book_id' => request('book_id'),
            'status' => 'Menunggu Persetujuan',
            'tanggal_pinjam' => now(),
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dikirim, menunggu persetujuan admin.');
    }
}
