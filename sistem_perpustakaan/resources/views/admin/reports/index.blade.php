@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="fw-bold mb-4">📄 Laporan Transaksi</h2>

    {{-- Filter --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
        </div>
        <div class="col-md-4">
            <label class="form-label">Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end gap-2">
            <button class="btn btn-primary" type="submit">Tampilkan</button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    {{-- Export Buttons --}}
    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('admin.reports.exportPdf', request()->query()) }}" class="btn btn-danger">
            📕 Export PDF
        </a>
        <a href="{{ route('admin.reports.exportExcel', request()->query()) }}" class="btn btn-success">
            📗 Export Excel
        </a>
    </div>

    {{-- Table --}}
    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Peminjam</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $trx)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->book->judul ?? '-' }}</td>
                    <td>{{ $trx->tanggal_pinjam ?? '-' }}</td>
                    <td>{{ $trx->tanggal_kembali ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $trx->status == 'Dipinjam' ? 'warning' : 'success' }}">
                            {{ $trx->status }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Tidak ada data transaksi</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
