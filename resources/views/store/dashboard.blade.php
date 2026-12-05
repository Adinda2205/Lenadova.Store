@extends('layouts.app')

@section('content')
<div class="container py-4">
    
    <!-- HEADER DASHBOARD -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0">Dashboard Keuangan</h3>
            <p class="text-muted small m-0">Ringkasan aktivitas transaksi & statistik anggaran akun Anda.</p>
        </div>
        <span class="badge px-3 py-2 rounded-pill fw-semibold shadow-sm" style="background: #ffe5ec; color: #d63384;">
            <i class="bi bi-circle-fill me-1 small"></i> Real-time Update
        </span>
    </div>

    <!-- KARTU STATISTIK DENGAN GRADASI PINK SOFT & GLASSMORPHISM -->
    <div class="row g-4 mb-5">
        
        <!-- CARD 1: TOTAL PENGELUARAN (GRADASI PINK SOFT AESTHETIC) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 text-white position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #ff85a2, #f72585); min-height: 160px;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="small fw-semibold opacity-90">Total Pengeluaran Lunas</span>
                        <h2 class="fw-bold my-2">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
                        <span class="badge bg-white bg-opacity-25 rounded-pill px-3 py-1 small">
                            <i class="bi bi-check-circle-fill me-1"></i>Dari {{ $totalTransaksiLunas }} transaksi berhasil
                        </span>
                    </div>
                    <div class="rounded-circle p-3 bg-white bg-opacity-20 d-flex align-items-center justify-content-center shadow-sm" style="width: 50px; height: 50px;">
                        <i class="bi bi-wallet2 fs-4 text-white"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 2: TOTAL TRANSAKSI (WHITE GLASS WITH PINK ACCENT) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 position-relative overflow-hidden bg-white" 
                 style="border-left: 5px solid #ff85a2 !important; min-height: 160px;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Total Transaksi</span>
                        <h2 class="fw-bold text-dark my-2">{{ $totalTransaksi }} <span class="fs-6 text-muted fw-normal">Order</span></h2>
                        <span class="text-secondary small">
                            <i class="bi bi-clock-history me-1"></i>Termasuk pending & selesai
                        </span>
                    </div>
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="background: #ffe5ec; color: #f72585; width: 50px; height: 50px;">
                        <i class="bi bi-receipt fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- CARD 3: RATA-RATA TRANSAKSI (WHITE GLASS WITH ROSE ACCENT) -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 position-relative overflow-hidden bg-white" 
                 style="border-left: 5px solid #ffb3c1 !important; min-height: 160px;">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-muted small fw-semibold">Rata-Rata Transaksi</span>
                        <h2 class="fw-bold text-dark my-2">Rp {{ number_format($rataRataPengeluaran, 0, ',', '.') }}</h2>
                        <span class="text-secondary small">
                            <i class="bi bi-calculator me-1"></i>Estimasi biaya per pesanan
                        </span>
                    </div>
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="background: #fff0f3; color: #ff4d6d; width: 50px; height: 50px;">
                        <i class="bi bi-graph-up-arrow fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- HERO SECTION BANNER DENGAN BACKGROUND GRADASI PINK-PUTIH SOFT -->
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center position-relative overflow-hidden" 
         style="background: linear-gradient(180deg, #fff0f3 0%, #ffffff 100%);">
        
        <div class="py-3">
            <span class="badge px-3 py-2 rounded-pill fw-semibold mb-3 border" style="background: #ffffff; color: #f72585; border-color: #ffc2d1 !important;">
                ✨ Jasa Desain Premium & Template PPT Poster
            </span>
            
            <h1 class="fw-extrabold text-dark display-5 mb-3">
                Wujudkan Desain Visual Impian Anda <br>bersama <span style="color: #f72585;">Lenadova</span><span style="color: #ff758f;">Store</span>
            </h1>
            
            <p class="text-muted col-lg-8 mx-auto lead fs-6 mb-4">
                Layanan pembuatan slide presentasi, poster event, branding kit, dan asset kreatif cepat dengan estetika terbaik.
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="/pemesanan" class="btn px-4 py-2.5 rounded-3 fw-bold text-white shadow-sm" style="background: linear-gradient(135deg, #ff758f, #f72585);">
                    <i class="bi bi-magic me-1"></i> Buat Pesanan Baru
                </a>
                <a href="/katalog" class="btn btn-outline-danger px-4 py-2.5 rounded-3 fw-bold" style="border-color: #ff758f; color: #f72585;">
                    <i class="bi bi-grid me-1"></i> Lihat Katalog
                </a>
            </div>
        </div>

    </div>

</div>
@endsection