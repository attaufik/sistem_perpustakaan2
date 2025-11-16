<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $booksCount = Book::count();
        $membersCount = User::role('member')->count();
        $transactionsCount = Transaction::count();
        $activeTransactions = Transaction::where('status', 'Dipinjam')->count();

        return view('staff.dashboard', compact(
            'booksCount',
            'membersCount',
            'transactionsCount',
            'activeTransactions'
        ));
    }
}
