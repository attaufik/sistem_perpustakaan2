@extends('layouts.app')

@section('content')
<h3 class="mb-4">📊 Dashboard</h3>

<div class="row">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Total Buku</h5>
                <h2>{{ $books }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Anggota</h5>
                <h2>{{ $members }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <h5>Transaksi Aktif</h5>
                <h2>{{ $activeTransactions }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection
