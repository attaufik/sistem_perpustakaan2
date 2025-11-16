@extends('layouts.app')

@section('content')
<h4 class="mb-3">🔁 Daftar Transaksi</h4>

<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Status</th>
            <th>Tanggal Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($transactions as $trx)
        <tr>
            <td>{{ $trx->user->name }}</td>
            <td>{{ $trx->book->title }}</td>
            <td>
                <span class="badge bg-{{ $trx->status === 'borrowed' ? 'warning' : ($trx->status === 'returned' ? 'success' : 'secondary') }}">
                    {{ ucfirst($trx->status) }}
                </span>
            </td>
            <td>{{ $trx->borrowed_at ?? '-' }}</td>
            <td>{{ $trx->due_at ?? '-' }}</td>
            <td>
                @if($trx->status == 'requested')
                    <form method="POST" action="{{ route('admin.transactions.approve', $trx) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-success">Setujui</button>
                    </form>
                @elseif($trx->status == 'borrowed')
                    <form method="POST" action="{{ route('admin.transactions.return', $trx) }}" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-primary">Kembalikan</button>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $transactions->links() }}
@endsection
