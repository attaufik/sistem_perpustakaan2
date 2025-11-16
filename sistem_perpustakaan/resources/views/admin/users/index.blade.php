@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">👥 Daftar Anggota</h1>

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse(\App\Models\User::role('mahasiswa')->get() as $index => $user)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">Belum ada anggota</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
