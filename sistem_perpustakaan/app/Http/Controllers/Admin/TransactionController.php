<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil semua transaksi beserta relasi user & buku
        $transactions = Transaction::with(['book', 'user'])->latest()->get();

        // Ambil semua buku
        $books = Book::orderBy('judul')->get();

        // Ambil semua user dengan role 'member'
        $members = User::whereHas('roles', function ($q) {
            $q->where('name', 'member');
        })->orderBy('name')->get();

        return view('admin.transactions.index', compact('transactions', 'books', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        Transaction::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'tanggal_pinjam' => now(),
            'status' => 'Dipinjam',
        ]);

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function approve($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->status === 'Menunggu Persetujuan') {
            $transaction->update([
                'status' => 'Dipinjam',
                'tanggal_pinjam' => now(),
            ]);
            return redirect()->route('admin.transactions.index')->with('success', 'Peminjaman telah disetujui.');
        }

        return redirect()->route('admin.transactions.index')->with('error', 'Transaksi tidak valid atau sudah diproses.');
    }

    public function update($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->update([
            'tanggal_kembali' => now(),
            'status' => 'Dikembalikan',
        ]);

        return redirect()->route('admin.transactions.index')->with('success', 'Buku telah dikembalikan.');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
