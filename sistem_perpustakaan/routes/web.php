<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\StaffController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Member\BorrowController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MailController;
use App\Models\Book;
use App\Models\User;
use App\Models\Transaction;
use Carbon\Carbon;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ======================= //
// ====== MAIL DEMO ====== //
// ======================= //
Route::get('/send-mail', [MailController::class, 'index']);
Route::post('/send-welcome-email', [MailController::class, 'sendWelcomeEmail']);
Route::post('/send-bulk-emails', [MailController::class, 'sendBulkEmails']);
Route::get('/create-demo-users', [MailController::class, 'createDemoUsers']);

// ======================= //
// ====== HOME PAGE ====== //
// ======================= //
Route::get('/', function () {
    return view('welcome');
});

// ======================= //
// ====== DASHBOARD ====== //
// ======================= //
Route::middleware(['auth'])->group(function () {

    // 📊 Dashboard umum (redirect berdasarkan role)
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('petugas')) {
            return redirect()->route('staff.dashboard');
        } elseif ($user->hasRole('member')) {
            return redirect()->route('member.dashboard');
        }

        abort(403);
    })->name('dashboard');

    // 👤 Dashboard Member
    Route::middleware(['role:member'])
        ->prefix('member')
        ->name('member.')
        ->group(function () {
            Route::get('dashboard', [BorrowController::class, 'dashboard'])->name('dashboard');
            Route::get('books', [BorrowController::class, 'index'])->name('books.index');
            Route::post('books/borrow', [BorrowController::class, 'store'])->name('books.borrow');
        });

    // ⚙️ Profil user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ======================= //
// ====== ADMIN AREA ===== //
// ======================= //
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 🧭 Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // 📂 CRUD Kategori
        Route::resource('categories', CategoryController::class);

        // 📚 CRUD Buku
        Route::resource('books', BookController::class);

        // 🔁 Transaksi
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
        Route::put('transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
        Route::delete('transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
        Route::patch('transactions/{id}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
        Route::patch('transactions/{id}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');

        // 👥 Anggota
        Route::prefix('members')->name('members.')->group(function () {
            Route::get('/', [MemberController::class, 'indexMembers'])->name('index');
            Route::get('/create', [MemberController::class, 'create'])->name('create');
            Route::post('/', [MemberController::class, 'store'])->name('store');
            Route::get('/{id}', [MemberController::class, 'show'])->name('show');
            Route::delete('/{id}', [MemberController::class, 'destroy'])->name('destroy');
        });

        // 👨‍💼 Petugas
        Route::prefix('staff')->name('staff.')->group(function () {
            Route::get('/', [StaffController::class, 'index'])->name('index');
            Route::get('/create', [StaffController::class, 'create'])->name('create');
            Route::post('/', [StaffController::class, 'store'])->name('store');
            Route::get('/{id}', [StaffController::class, 'show'])->name('show');
            Route::delete('/{id}', [StaffController::class, 'destroy'])->name('destroy');
        });

        // 📄 Laporan
        Route::get('reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/pdf', [App\Http\Controllers\Admin\ReportController::class, 'exportPdf'])->name('reports.exportPdf');
        Route::get('reports/excel', [App\Http\Controllers\Admin\ReportController::class, 'exportExcel'])->name('reports.exportExcel');
    });

// ======================= //
// ====== STAFF AREA ===== //
// ======================= //
Route::middleware(['auth', 'role:petugas'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // 🧭 Dashboard Petugas
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

        // 📚 Buku
        Route::get('/books', [BookController::class, 'index'])->name('books.index');

        // 🔁 Transaksi
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::patch('/transactions/{id}/approve', [TransactionController::class, 'approve'])->name('transactions.approve');
        Route::patch('/transactions/{id}/reject', [TransactionController::class, 'reject'])->name('transactions.reject');
    });

// ======================= //
// ====== API STATS ====== //
// ======================= //
Route::get('/api/transaction-stats', [TransactionController::class, 'getMonthlyStats'])
    ->middleware('auth')
    ->name('api.transaction.stats');

require __DIR__ . '/auth.php';
