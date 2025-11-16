@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Poppins', sans-serif;
    }

    .profile-container {
        max-width: 700px;
        margin: 60px auto;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .profile-header h1 {
        font-weight: 700;
        color: #0d6efd;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
    }

    .profile-header p {
        color: #6c757d;
        margin-top: 5px;
    }

    .profile-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        padding: 35px 40px;
    }

    label {
        font-weight: 500;
        color: #333;
    }

    input.form-control {
        border-radius: 10px;
        padding: 12px;
        border: 1px solid #ced4da;
        transition: all 0.2s ease;
    }

    input.form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
    }

    .btn-primary {
        border-radius: 10px;
        padding: 12px 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }

    .alert {
        border-radius: 10px;
    }
</style>

<div class="profile-container">
    <div class="profile-header">
        <h1>
            🧑‍💼 Profil Admin
        </h1>
        <p>Kelola informasi akun Anda dengan aman.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success text-center">{{ session('status') }}</div>
    @endif

    <div class="profile-card">
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PATCH')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name', auth()->user()->name) }}" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email', auth()->user()->email) }}" required>
            </div>

            <hr class="my-4">

            <div class="mb-3">
                <label>Password Baru (opsional)</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
            </div>

            <div class="mb-4">
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
