<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['book', 'user']);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . " 00:00:00",
                $request->end_date . " 23:59:59"
            ]);
        }

        $transactions = $query->latest()->get();

        return view('admin.reports.index', compact('transactions'));
    }

    public function exportPdf(Request $request)
    {
        $query = Transaction::with(['book', 'user']);

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . " 00:00:00",
                $request->end_date . " 23:59:59"
            ]);
        }

        $transactions = $query->latest()->get();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('transactions'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan_transaksi_perpustakaan.pdf');
    }

    public function exportExcel(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;
        return Excel::download(new TransactionsExport($start, $end), 'laporan_transaksi.xlsx');
    }
}
