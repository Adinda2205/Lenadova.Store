@extends('layouts.app')

@section('content')
<div class="container py-4">
    
    <!-- HEADER Halaman Katalog -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="bi bi-collection-play me-2 text-danger"></i>Katalog Desain PPT & Poster</h3>
            <p class="text-muted small m-0">Pilih konsep poster atau slide preset untuk project Anda (Klik gambar untuk Zoom In/Out)</p>
        </div>
        <span class="badge bg-pink-soft text-danger px-3 py-2 rounded-pill fw-semibold">{{ count($designs) }} Produk Tampil</span>
    </div>

    <!-- GRID KATALOG PRODUK -->
    <div class="row g-4">
        @foreach($designs as $item)
        <div class="col-md-6 col-lg-6">
            <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative hover-card bg-white">
                
                <!-- CONTAINER GAMBAR (MENYESUAIKAN UKURAN ASLI) -->
                <div class="position-relative bg-light text-center p-2 cursor-pointer overflow-hidden" onclick="bukaZoom('{{ $item['image'] }}', '{{ $item['title'] }}')">
                    
                    <!-- Gambar menyesuaikan rasio asli tanpa terpotong -->
                    <img src="{{ $item['image'] }}" class="img-fluid rounded-3 catalog-img" alt="{{ $item['title'] }}" style="max-height: 380px; width: 100%; object-fit: contain; transition: transform 0.3s ease;">
                    
                    <!-- Overlay Hover Icon Zoom -->
                    <div class="zoom-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-25 opacity-0 hover-opacity-100 transition-all">
                        <span class="btn btn-light btn-sm rounded-pill shadow-sm px-3 fw-semibold"><i class="bi bi-zoom-in me-1"></i> Klik untuk Zoom</span>
                    </div>

                    <!-- Badge Kategori & Rating -->
                    <div class="position-absolute top-0 start-0 p-3 w-100 d-flex justify-content-between align-items-center pointer-events-none">
                        <span class="badge bg-white text-dark shadow-sm px-3 py-2 rounded-pill fw-bold small">
                            <i class="bi bi-tag-fill me-1 text-danger"></i>{{ $item['category'] }}
                        </span>
                        <span class="badge bg-warning text-dark shadow-sm px-3 py-2 rounded-pill fw-bold small">
                            ★ {{ $item['rating'] }}
                        </span>
                    </div>
                </div>

                <!-- CARD BODY -->
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold text-dark mb-2">{{ $item['title'] }}</h5>
                        
                        <div class="d-flex gap-2 mb-3">
                            <span class="badge bg-light text-secondary border px-2 py-1 rounded-2 small"><i class="bi bi-layers me-1"></i>{{ $item['slides'] }}</span>
                            <span class="badge bg-light text-secondary border px-2 py-1 rounded-2 small"><i class="bi bi-palette me-1"></i>{{ $item['color'] }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                        <h4 class="fw-bold text-success m-0">{{ $item['price'] }}</h4>
                        <a href="/pemesanan" class="btn btn-pink px-4 py-2 rounded-3 fw-bold shadow-sm">
                            <i class="bi bi-cart-plus me-1"></i> Pesan
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</div>

<!-- POP-UP LIGHTBOX CUSTOM (PURE JAVASCRIPT) -->
<div id="customZoomModal" onclick="tutupZoom()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0, 0, 0, 0.85); backdrop-filter: blur(8px); z-index: 99999; align-items: center; justify-content: center; cursor: pointer;">
    <div style="position: relative; max-width: 90%; max-height: 90%; text-align: center;" onclick="event.stopPropagation()">
        <button type="button" onclick="tutupZoom()" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 30px; font-weight: bold; cursor: pointer;">&times;</button>
        <h6 id="customZoomTitle" class="text-white fw-bold mb-3"></h6>
        <img id="customZoomImg" src="" class="img-fluid rounded-3 shadow-lg" style="max-height: 80vh; max-width: 100%; object-fit: contain; border: 3px solid rgba(255, 255, 255, 0.2);">
    </div>
</div>

<!-- STYLES & JAVASCRIPT LOGIC -->
<style>
.cursor-pointer { cursor: pointer; }
.hover-card:hover .catalog-img { transform: scale(1.02); }
.hover-card:hover .zoom-overlay { opacity: 1 !important; }
.transition-all { transition: all 0.3s ease; }
.pointer-events-none { pointer-events: none; }
</style>

<script>
function bukaZoom(src, title) {
    document.getElementById('customZoomImg').src = src;
    document.getElementById('customZoomTitle').innerText = title;
    var modal = document.getElementById('customZoomModal');
    modal.style.display = 'flex';
}

function tutupZoom() {
    var modal = document.getElementById('customZoomModal');
    modal.style.display = 'none';
}

// Tutup zoom jika tombol ESC diklik
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        tutupZoom();
    }
});
</script>
@endsection