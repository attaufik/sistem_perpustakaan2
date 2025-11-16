@extends('layouts.app')

@section('content')
<style>
    /* === Background & Animations === */
    body {
        background: linear-gradient(135deg, #eef2ff 0%, #dbeafe 100%);
    }
    .hero-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 280px;
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        border-bottom-left-radius: 50% 20%;
        border-bottom-right-radius: 50% 20%;
    }
    .card-glass {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        border-radius: 20px;
        transition: all 0.3s ease-in-out;
    }
    .card-glass:hover {
        transform: translateY(-4px);
    }
    .form-control, .form-select {
        padding: 12px 14px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }
    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1e3a8a);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
    }
</style>

<div class="hero-bg"></div>

<div class="container position-relative mt-5 pt-5">
    <div class="row align-items-center">
        {{-- SVG Ilustrasi di kiri --}}
        <div class="col-lg-6 text-center mb-4 mb-lg-0">
            <svg width="100%" height="auto" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                <circle cx="250" cy="200" r="200" fill="#dbeafe"/>
                <rect x="150" y="160" width="200" height="150" rx="20" fill="#60a5fa"/>
                <rect x="170" y="180" width="160" height="30" rx="6" fill="#bfdbfe"/>
                <rect x="170" y="220" width="160" height="30" rx="6" fill="#93c5fd"/>
                <rect x="170" y="260" width="100" height="30" rx="6" fill="#bfdbfe"/>
                <path d="M230 120 L250 80 L270 120 Z" fill="#1e3a8a"/>
            </svg>
            <p class="text-secondary mt-3">✨ Tambahkan anggota baru dengan mudah di sistem perpustakaan Anda.</p>
        </div>

        {{-- Form di kanan --}}
        <div class="col-lg-6">
            <div class="card card-glass p-4 shadow-lg">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-primary mb-1">🧩 Tambah Pengguna Baru</h2>
                    <p class="text-muted mb-0">Isi data pengguna dengan lengkap dan benar</p>
                </div>

                {{-- Notifikasi --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>⚠️ {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form --}}
                <form action="{{ route('admin.members.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('admin.members.index') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3">
                            ⬅ Kembali
                        </a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3">
                            💾 Simpan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
