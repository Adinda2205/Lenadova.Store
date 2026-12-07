@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- HEADER DASHBOARD KEUANGAN -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="fw-bold text-dark m-0">Dashboard Keuangan</h3>
            <p class="text-muted small m-0">Ringkasan aktivitas transaksi & statistik anggaran akun Anda.</p>
        </div>
        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #fce4ec; color: #e91e63;">
            ● Real-time Update
        </span>
    </div>

    <!-- 3 KARTU STATISTIK ASLI (PINK & PUTIH) -->
    <div class="row g-4 mb-4">
        <!-- KARTU 1: PINK -->
        <div class="col-md-4">
            <div class="p-4 rounded-4 text-white shadow-sm h-100" style="background: linear-gradient(135deg, #f43f85 0%, #e91e63 100%);">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small fw-semibold opacity-90">Total Pendapatan Lunas</span>
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                        <i class="bi bi-wallet2" style="color: #e91e63;"></i>
                    </div>
                </div>
                <h2 class="fw-bold my-2" id="dashTotalRevenue">Rp 0</h2>
                <span class="badge rounded-pill px-3 py-1 small" style="background-color: rgba(255,255,255,0.2);" id="dashSuccessBadge">
                    ✔ Dari 0 transaksi berhasil
                </span>
            </div>
        </div>

        <!-- KARTU 2: PUTIH -->
        <div class="col-md-4">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100" style="border-left: 4px solid #f43f85 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Total Transaksi</span>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #fce4ec; color: #e91e63;">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
                <div class="d-flex align-items-baseline gap-2 my-2">
                    <h2 class="fw-bold text-dark m-0" id="dashTotalOrders">0</h2>
                    <span class="text-muted small">Order</span>
                </div>
                <small class="text-muted"><i class="bi bi-clock me-1"></i> Termasuk pending & selesai</small>
            </div>
        </div>

        <!-- KARTU 3: PUTIH -->
        <div class="col-md-4">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100" style="border-left: 4px solid #f43f85 !important;">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="small text-muted fw-semibold">Rata-Rata Transaksi</span>
                    <div class="rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: #fce4ec; color: #e91e63;">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark my-2" id="dashAvgOrder">Rp 0</h2>
                <small class="text-muted"><i class="bi bi-calculator me-1"></i> Estimasi biaya per pesanan</small>
            </div>
        </div>
    </div>

    <!-- BANNER PINK AESTHETIC (PERSIS TEKS, FONT & WARNA ASLI) -->
    <div class="p-5 rounded-4 text-center shadow-sm" style="background: linear-gradient(180deg, #fff0f5 0%, #fff8fa 100%); border: 1px solid #fce4ec;">
        <span class="badge bg-white rounded-pill px-4 py-2 mb-4 fw-semibold shadow-sm" style="color: #e91e63; border: 1px solid #f8bbd0;">
            ✨ Jasa Desain Premium & Template PPT Poster
        </span>
        <h1 class="text-dark mb-3" style="font-weight: 300; font-size: 2.75rem; letter-spacing: -0.5px; line-height: 1.25;">
            Wujudkan Desain Visual Impian Anda<br>
            bersama <span style="background: linear-gradient(90deg, #e91e63 0%, #f48fb1 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 400;">LenadovaStore</span>
        </h1>
        <p class="text-muted mx-auto mb-4" style="max-width: 620px; font-weight: 300; line-height: 1.7;">
            Layanan pembuatan slide presentasi, poster event, branding kit, dan asset kreatif cepat dengan estetika terbaik.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ url('/pemesanan') }}" class="btn text-white fw-semibold px-4 py-2.5 rounded-3 shadow-sm" style="background: linear-gradient(90deg, #f43f85 0%, #e91e63 100%); border: none;">
                <i class="bi bi-magic me-2"></i> Buat Pesanan Baru
            </a>
            <a href="{{ url('/katalog') }}" class="btn bg-white fw-semibold px-4 py-2.5 rounded-3" style="color: #e91e63; border: 1px solid #f8bbd0;">
                <i class="bi bi-grid me-2"></i> Lihat Katalog
            </a>
        </div>
    </div>
</div>

<!-- SKRIP OTOMATIS HUBUNGKAN DATA TRANSAKSI -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const transactions = JSON.parse(localStorage.getItem('lenadova_transactions')) || [];
    
    let totalRevenue = 0;
    transactions.forEach(item => {
        totalRevenue += parseInt(item.total) || 0;
    });

    const totalOrders = transactions.length;
    const avgOrder = totalOrders > 0 ? Math.round(totalRevenue / totalOrders) : 0;

    document.getElementById('dashTotalRevenue').textContent = "Rp " + totalRevenue.toLocaleString('id-ID');
    document.getElementById('dashSuccessBadge').textContent = "✔ Dari " + totalOrders + " transaksi berhasil";
    document.getElementById('dashTotalOrders').textContent = totalOrders;
    document.getElementById('dashAvgOrder').textContent = "Rp " + avgOrder.toLocaleString('id-ID');
});
</script>
@endsection