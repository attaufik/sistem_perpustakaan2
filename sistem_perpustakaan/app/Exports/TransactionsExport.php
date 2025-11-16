<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start;
    protected $end;

    public function __construct($start = null, $end = null)
    {
        $this->start = $start;
        $this->end = $end;
    }

    public function collection()
    {
        $query = Transaction::with(['book', 'user']);

        if ($this->start && $this->end) {
            $query->whereBetween('created_at', [
                $this->start . " 00:00:00",
                $this->end . " 23:59:59"
            ]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Peminjam',
            'Judul Buku',
            'Tanggal Pinjam',
            'Tanggal Kembali',
            'Status',
            'Dibuat Pada'
        ];
    }

    public function map($trx): array
    {
        static $i = 0;
        return [
            ++$i,
            $trx->user->name ?? '-',
            $trx->book->judul ?? '-',
            $trx->tanggal_pinjam ?? '-',
            $trx->tanggal_kembali ?? '-',
            $trx->status ?? '-',
            $trx->created_at->format('d M Y H:i')
        ];
    }
}
