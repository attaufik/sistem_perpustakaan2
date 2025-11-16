<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['book', 'user'])->latest()->get();
        $books = Book::orderBy('judul')->get();
        $members = User::role('member')->orderBy('name')->get();

        return view('admin.transactions.index', compact('transactions', 'books', 'members'));
    }

    // ✅ Mahasiswa mengajukan peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        Transaction::create([
            'user_id' => auth()->id(),
            'book_id' => $request->book_id,
            'status' => 'Menunggu Persetujuan',
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman telah dikirim. Menunggu persetujuan petugas.');
    }

    // 🧾 Petugas menyetujui peminjaman
    public function approve($id)
    {
        $trx = Transaction::findOrFail($id);
        $trx->update([
            'tanggal_pinjam' => now(),
            'status' => 'Dipinjam',
        ]);

        return redirect()->back()->with('success', 'Peminjaman telah disetujui.');
    }

    // ❌ Petugas menolak peminjaman
    public function reject($id)
    {
        $trx = Transaction::findOrFail($id);
        $trx->update(['status' => 'Ditolak']);

        return redirect()->back()->with('error', 'Pengajuan peminjaman ditolak.');
    }

    // 🔁 Pengembalian
    public function update($id)
    {
        $trx = Transaction::findOrFail($id);
        $trx->update([
            'tanggal_kembali' => now(),
            'status' => 'Dikembalikan',
        ]);

        return redirect()->back()->with('success', 'Buku telah dikembalikan.');
    }

    // 🗑️ Hapus transaksi
    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Transaksi dihapus.');
    }

    // 📊 API untuk grafik transaksi (dipakai di dashboard)
    public function getMonthlyStats()
    {
        // Ambil 6 bulan terakhir
        $months = collect(range(5, 0))->map(function ($i) {
            return now()->subMonths($i)->format('F');
        });

        $borrowedCounts = collect(range(5, 0))->map(function ($i) {
            return Transaction::whereMonth('tanggal_pinjam', now()->subMonths($i)->month)
                ->whereYear('tanggal_pinjam', now()->subMonths($i)->year)
                ->where('status', 'Dipinjam')
                ->count();
        });

        $returnedCounts = collect(range(5, 0))->map(function ($i) {
            return Transaction::whereMonth('tanggal_kembali', now()->subMonths($i)->month)
                ->whereYear('tanggal_kembali', now()->subMonths($i)->year)
                ->where('status', 'Dikembalikan')
                ->count();
        });

        return response()->json([
            'months' => $months,
            'borrowed' => $borrowedCounts,
            'returned' => $returnedCounts,
        ]);
    }
}
