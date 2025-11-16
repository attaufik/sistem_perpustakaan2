@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Judul dan Deskripsi Singkat --}}
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary mb-2">👔 Tambah Petugas Baru</h1>
        <p class="text-muted fs-5">Isi data dengan lengkap untuk menambahkan petugas baru ke dalam sistem perpustakaan.</p>
        <hr class="w-25 mx-auto border-primary opacity-75">
    </div>

    <div class="row align-items-center justify-content-center g-5">

        {{-- Kolom Kiri (Form Tambah Petugas) --}}
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4 p-4 position-relative overflow-hidden">

                {{-- Hiasan Background --}}
                <div class="position-absolute top-0 end-0 opacity-10">
                    <svg width="120" height="120" viewBox="0 0 100 100">
                        <circle cx="50" cy="50" r="50" fill="#60a5fa"/>
                    </svg>
                </div>

                <h4 class="fw-bold text-center text-primary mb-4">📝 Formulir Petugas</h4>

                <form action="{{ route('admin.staff.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control rounded-3 shadow-sm" value="{{ old('name') }}" placeholder="Masukkan nama lengkap..." required>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control rounded-3 shadow-sm" value="{{ old('email') }}" placeholder="contoh: petugas@mail.com" required>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control rounded-3 shadow-sm" placeholder="Minimal 8 karakter" required>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control rounded-3 shadow-sm" required>
                    </div>

                    {{-- Tombol --}}
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                            ⬅ Kembali
                        </a>
                        <button type="submit" class="btn btn-primary rounded-3 px-4 shadow-sm">
                            💾 Simpan Petugas
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan (Ilustrasi SVG + Quotes) --}}
        <div class="col-lg-5 text-center">
            <div class="d-flex justify-content-center">
                <svg width="100%" height="auto" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg" style="max-width: 85%;">
                    <circle cx="250" cy="200" r="200" fill="#dbeafe"/>
                    <rect x="150" y="160" width="200" height="150" rx="20" fill="#60a5fa"/>
                    <rect x="170" y="180" width="160" height="30" rx="6" fill="#bfdbfe"/>
                    <rect x="170" y="220" width="160" height="30" rx="6" fill="#93c5fd"/>
                    <rect x="170" y="260" width="100" height="30" rx="6" fill="#bfdbfe"/>
                    <path d="M230 120 L250 80 L270 120 Z" fill="#1e3a8a"/>
                </svg>
            </div>

            {{-- Tambahan Quotes atau Deskripsi --}}
            <div class="mt-4">
                <h5 class="fw-bold text-primary">"Kerja tim hebat dimulai dari individu yang berdedikasi."</h5>
                <p class="text-muted fst-italic mt-2">Bersama kita bangun pelayanan perpustakaan yang lebih baik 💼📘</p>
            </div>
        </div>
    </div>
</div>
@endsection
