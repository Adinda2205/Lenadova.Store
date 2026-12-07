@extends('layouts.app')

@section('content')
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4" data-aos="zoom-in">
        <!-- Glassmorphism Card Sesuai Design Figma -->
        <div class="glass-card p-4 p-md-5 text-center shadow-lg rounded-4" style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3);">
            
            <!-- Logo LenadovaStore dari ImgBB -->
            <div class="mb-3">
                <img src="https://i.ibb.co.com/QjmHYMq8/Logo-Lenadova.jpg" 
                     alt="LenadovaStore Logo" 
                     style="height: 90px; width: 90px; object-fit: cover;" 
                     class="rounded-circle shadow-sm">
            </div>

            <!-- Judul Form -->
            <h5 class="fw-bold mb-4 text-dark">Silakan masuk ke akun Anda</h5>

            <!-- Form Login -->
            <form action="{{ route('dashboard') }}" method="GET">
                <div class="mb-3 text-start">
                    <label class="form-label fw-semibold small text-secondary">Masukkan Email/Username</label>
                    <input type="text" 
                           class="form-control rounded-3 border-0 py-2 px-3 shadow-sm" 
                           style="background-color: #f1f3f5;" 
                           placeholder="hellolenadova.store@gmail.com" 
                           required>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label fw-semibold small text-secondary">Masukkan Kata Sandi</label>
                    <input type="password" 
                           class="form-control rounded-3 border-0 py-2 px-3 shadow-sm" 
                           style="background-color: #f1f3f5;" 
                           placeholder="••••••••" 
                           required>
                </div>

                <!-- Tombol Masuk Pink Soft -->
                <button type="submit" class="btn btn-pink w-100 py-2 fw-bold rounded-3 shadow-sm">
                    Masuk
                </button>
            </form>

        </div>
    </div>
</div>
@endsection