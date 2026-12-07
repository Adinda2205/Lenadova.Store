<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LenadovaStore - Jasa Desain & Template Aesthetic</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>

    {{-- Navigasi Navbar HANYA muncul jika TIDAK di halaman login --}}
    @if(!request()->routeIs('login'))
    <nav class="navbar navbar-expand-lg sticky-top glass-card my-2 mx-3 px-3">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold fs-4 text-dark d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <img src="https://i.ibb.co.com/QjmHYMq8/Logo-Lenadova.jpg" 
                     alt="LenadovaStore Logo" 
                     style="height: 42px; width: 42px; object-fit: cover;" 
                     class="rounded-circle shadow-sm">
                <span>Lenadova<span style="color: #2e8b57;">Store</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2 fw-semibold">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active text-success fw-bold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog') ? 'active text-success fw-bold' : '' }}" href="{{ route('catalog') }}">Katalog Desain</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('order') ? 'active text-success fw-bold' : '' }}" href="{{ route('order') }}">Form Pemesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('history') ? 'active text-success fw-bold' : '' }}" href="{{ route('history') }}">Riwayat Order</a>
                    </li>
                </ul>
                <div class="ms-lg-4">
                    <a href="{{ route('login') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3"><i class="bi bi-box-arrow-right me-1"></i> Keluar</a>
                </div>
            </div>
        </div>
    </nav>
    @endif

    <main class="py-4">
        @yield('content')
    </main>

    <footer class="text-center py-4 text-muted mt-5 border-top">
        <p class="mb-0">&copy; 2026 LenadovaStore. Premium Aesthetic Design Services.</p>
    </footer>

</body>
</html>