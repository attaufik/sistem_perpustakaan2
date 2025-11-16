<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $booksCount = Book::count();
        $membersCount = User::role('member')->count();
        $staffCount = User::role('petugas')->count();
        $transactionsCount = Transaction::count();
        $activeTransactions = Transaction::where('status', 'Dipinjam')->count();

        // Grafik transaksi bulanan
        $months = [];
        $borrowedCounts = [];
        $returnedCounts = [];

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->startOfMonth()->subMonths($i);
            $monthLabel = $date->format('M Y');

            $borrowed = Transaction::whereBetween('created_at', [$date->startOfMonth(), $date->endOfMonth()])
                ->where('status', 'Dipinjam')
                ->count();

            $returned = Transaction::whereBetween('created_at', [$date->startOfMonth(), $date->endOfMonth()])
                ->where('status', 'Dikembalikan')
                ->count();

            $months[] = $monthLabel;
            $borrowedCounts[] = $borrowed;
            $returnedCounts[] = $returned;
        }

        return view('admin.dashboard', compact(
            'booksCount',
            'membersCount',
            'staffCount',
            'transactionsCount',
            'activeTransactions',
            'months',
            'borrowedCounts',
            'returnedCounts'
        ));
    }
}
