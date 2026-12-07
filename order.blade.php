@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- HEADER -->
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark m-0">📊 Kalkulator Estimasi Biaya Desain</h3>
        <p class="text-muted small">Hitung estimasi total biaya pengerjaan desain Anda secara transparan & instan.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- CARD KIRI: KUSTOMISASI PESANAN -->
        <div class="col-lg-6">
            <div class="bg-white p-4 rounded-4 shadow-sm border">
                <h5 class="fw-bold text-success mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-sliders"></i> Kustomisasi Pesanan
                </h5>

                <form id="orderForm">
                    <!-- 1. INPUT NAMA PEMESAN -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Nama Pemesan</label>
                        <input type="text" id="customerName" class="form-control rounded-3" placeholder="Masukkan nama Anda..." required>
                    </div>

                    <!-- 2. KATEGORI DESAIN -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Kategori Desain</label>
                        <select id="categorySelect" class="form-select rounded-3">
                            <option value="3000" data-name="Slide Presentasi / PPT" data-unit="slide">Slide Presentasi / PPT (Rp 3.000 / slide)</option>
                            <option value="10000" data-name="Poster / Flyer Event" data-unit="desain">Poster / Flyer Event (Rp 10.000 / desain)</option>
                        </select>
                    </div>

                    <!-- 3. JUMLAH UNIT/SLIDE -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold text-dark small m-0">Jumlah Unit/Slide:</label>
                            <span id="qtyVal" class="fw-bold text-danger">5</span>
                        </div>
                        <input type="range" class="form-range" id="qtyInput" min="1" max="50" value="5">
                    </div>

                    <!-- 4. OPSI REVISI -->
                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark small d-block">Opsi Revisi</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="revisionOption" id="revNormal" value="0" checked>
                            <label class="form-check-label small" for="revNormal">Tanpa Revisi / Revisi ≤ 1 Jam (Gratis)</label>
                        </div>
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="radio" name="revisionOption" id="revExtra" value="2000">
                            <label class="form-check-label small" for="revExtra">Revisi Lebih dari 1 Jam (+Rp 2.000)</label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- CARD KANAN: RINCIAN BIAYA -->
        <div class="col-lg-5">
            <div class="p-4 rounded-4 text-white shadow-sm" style="background-color: #237845;">
                <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-receipt"></i> Rincian Biaya
                </h5>

                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-white-50">Harga Dasar:</span>
                    <span id="basePriceTxt">Rp 15.000</span>
                </div>
                <div class="d-flex justify-content-between mb-3 small">
                    <span class="text-white-50">Biaya Revisi (> 1 Jam):</span>
                    <span id="revisionPriceTxt">Rp 0</span>
                </div>

                <hr class="border-light opacity-25">

                <div class="d-flex justify-content-between align-items-center my-4">
                    <span class="fw-bold">Total Estimasi:</span>
                    <h3 class="fw-bold m-0 text-warning" id="totalPriceTxt">Rp 15.000</h3>
                </div>

                <!-- TOMBOL LANJUTKAN PEMESANAN -->
                <button onclick="sendToWhatsApp()" class="btn w-100 fw-bold py-2.5 rounded-3 text-white shadow-sm" style="background-color: #f06292; border: none;">
                    <i class="bi bi-whatsapp me-2"></i> Lanjutkan Pemesanan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT HITUNG BIAYA, SIMPAN TRANSAKSI OTOMATIS & WHATSAPP -->
<script>
const categorySelect = document.getElementById('categorySelect');
const qtyInput = document.getElementById('qtyInput');
const qtyVal = document.getElementById('qtyVal');
const revisionRadios = document.getElementsByName('revisionOption');

const basePriceTxt = document.getElementById('basePriceTxt');
const revisionPriceTxt = document.getElementById('revisionPriceTxt');
const totalPriceTxt = document.getElementById('totalPriceTxt');

function calculateTotal() {
    const unitPrice = parseInt(categorySelect.value);
    const qty = parseInt(qtyInput.value);
    qtyVal.textContent = qty;

    const basePrice = unitPrice * qty;

    let revisionFee = 0;
    for (const radio of revisionRadios) {
        if (radio.checked) {
            revisionFee = parseInt(radio.value);
            break;
        }
    }

    const total = basePrice + revisionFee;

    basePriceTxt.textContent = "Rp " + basePrice.toLocaleString('id-ID');
    revisionPriceTxt.textContent = "Rp " + revisionFee.toLocaleString('id-ID');
    totalPriceTxt.textContent = "Rp " + total.toLocaleString('id-ID');

    return { basePrice, revisionFee, total, qty };
}

categorySelect.addEventListener('change', calculateTotal);
qtyInput.addEventListener('input', calculateTotal);
revisionRadios.forEach(r => r.addEventListener('change', calculateTotal));

calculateTotal();

function saveTransactionAutomatically(transactionData) {
    // Ambil data transaksi yang sudah tersimpan sebelumnya (kosong jika belum ada)
    const existingData = JSON.parse(localStorage.getItem('lenadova_transactions')) || [];
    
    // Tambahkan transaksi terbaru di urutan paling atas
    existingData.unshift(transactionData);
    
    // Simpan kembali secara otomatis
    localStorage.setItem('lenadova_transactions', JSON.stringify(existingData));
}

function sendToWhatsApp() {
    const customerName = document.getElementById('customerName').value.trim();

    if (!customerName) {
        alert('Mohon isi Nama Pemesan terlebih dahulu!');
        document.getElementById('customerName').focus();
        return;
    }

    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
    const categoryName = selectedOption.getAttribute('data-name');
    const unitName = selectedOption.getAttribute('data-unit');

    const result = calculateTotal();
    const revisionStatus = result.revisionFee > 0 
        ? 'Revisi > 1 Jam (+Rp 2.000)' 
        : 'Tanpa Revisi / ≤ 1 Jam (Gratis)';

    // 1. CATAT OTOMATIS KE RIWAYAT & LAPORAN KEUANGAN
    const now = new Date();
    const formattedDate = now.toLocaleDateString('id-ID', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });

    const newTransaction = {
        id: 'INV-' + Date.now().toString().slice(-6),
        date: formattedDate,
        customerName: customerName,
        category: categoryName,
        qty: result.qty + ' ' + unitName,
        revision: result.revisionFee > 0 ? 'Ya (+Rp 2.000)' : 'Tidak (Rp 0)',
        total: result.total,
        status: 'Masuk / Diproses'
    };

    saveTransactionAutomatically(newTransaction);

    // 2. FORMAT PESAN WA
    let text = `Halo *LenadovaStore*! Saya ingin pesan jasa desain:\n\n`;
    text += `🧾 *No. Order:* ${newTransaction.id}\n`;
    text += `👤 *Nama Pemesan:* ${customerName}\n`;
    text += `📌 *Kategori:* ${categoryName}\n`;
    text += `🔢 *Jumlah Unit/Slide:* ${result.qty}\n`;
    text += `⏱️ *Opsi Revisi:* ${revisionStatus}\n\n`;
    text += `💰 *Total Estimasi:* Rp ${result.total.toLocaleString('id-ID')}\n\n`;
    text += `Mohon informasi langkah pembayaran selanjutnya. Terima kasih!`;

    const phoneNumber = "6285759121697";
    const waUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(text)}`;

    window.open(waUrl, '_blank');
}
</script>
@endsection