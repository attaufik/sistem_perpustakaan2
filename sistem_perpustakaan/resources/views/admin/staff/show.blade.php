@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="fw-bold text-primary">👨‍💼 Detail Petugas</h1>
            <p class="text-muted mb-0">Profil dan informasi lengkap petugas perpustakaan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary px-4">
            🏠 Dashboard
        </a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0 align-items-center">
            
            {{-- Kiri: SVG --}}
            <div class="col-md-5 bg-light d-flex justify-content-center align-items-center p-4">
                <svg width="100%" height="auto" viewBox="0 0 400 400" xmlns="http://www.w3.org/2000/svg" style="max-width: 90%;">
                    <circle cx="200" cy="200" r="180" fill="#dbeafe"/>
                    <rect x="140" y="200" width="120" height="120" rx="20" fill="#3b82f6"/>
                    <rect x="155" y="220" width="90" height="60" rx="10" fill="#60a5fa"/>
                    <circle cx="200" cy="150" r="40" fill="#93c5fd"/>
                    <rect x="160" y="120" width="80" height="15" rx="5" fill="#1e3a8a"/>
                    <rect x="180" y="105" width="40" height="15" rx="3" fill="#1e40af"/>
                    <circle cx="200" cy="270" r="8" fill="#facc15"/>
                    <rect x="180" y="290" width="40" height="15" rx="5" fill="#2563eb"/>
                    <circle cx="80" cy="80" r="8" fill="#2563eb"/>
                    <circle cx="320" cy="90" r="6" fill="#60a5fa"/>
                    <circle cx="330" cy="300" r="10" fill="#1e3a8a"/>
                    <circle cx="90" cy="310" r="6" fill="#93c5fd"/>
                </svg>
            </div>

            {{-- Kanan: Data --}}
            <div class="col-md-7 p-5">
                <h2 class="fw-bold mb-3 text-dark">{{ $staff->name }}</h2>
                <p class="text-muted mb-4">
                    Petugas bertanggung jawab dalam pengelolaan koleksi dan pelayanan kepada anggota perpustakaan.
                </p>

                <div class="mb-3">
                    <h6 class="text-uppercase text-primary fw-bold">Email</h6>
                    <p class="fs-6 text-secondary">{{ $staff->email }}</p>
                </div>

                <div class="mb-3">
                    <h6 class="text-uppercase text-primary fw-bold">Tanggal Bergabung</h6>
                    <p class="fs-6 text-secondary">{{ $staff->created_at->format('d M Y') }}</p>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-5">
                    <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
                        ⬅ Kembali ke Daftar
                    </a>

                    <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST" onsubmit="return confirm('Yakin hapus petugas ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger rounded-3 px-4">
                            🗑️ Hapus Petugas
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
