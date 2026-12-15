@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h3 class="fw-bold text-dark m-0">📊 Kalkulator Estimasi Biaya Desain</h3>
        <p class="text-muted small">Hitung estimasi total biaya pengerjaan desain Anda secara transparan & instan.</p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-lg-6">
            <div class="bg-white p-4 rounded-4 shadow-sm border">
                <h5 class="fw-bold text-success mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-sliders"></i> Kustomisasi Pesanan
                </h5>

                <form id="orderForm">
                    @csrf   

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Nama Pemesan</label>
                        <input type="text" id="customerName"
                            class="form-control rounded-3"
                            placeholder="Masukkan nama Anda..." required maxlength="255">
                    </div>

                    <!-- TANGGAL TRANSAKSI MANUAL -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">
                            Tanggal Pemesanan
                        </label>
                        <input type="date" id="transactionDate"
                            class="form-control rounded-3"
                            value="{{ now()->format('Y-m-d') }}"
                            max="{{ now()->format('Y-m-d') }}" required>
                        <small class="text-muted">
                            Pilih tanggal transaksi, termasuk tanggal sebelumnya.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small">Kategori Desain</label>
                        <select id="categorySelect" class="form-select rounded-3">
                            <option value="3000" data-name="Slide Presentasi / PPT" data-unit="slide">
                                Slide Presentasi / PPT (Rp 3.000 / slide)
                            </option>
                            <option value="10000" data-name="Poster / Flyer Event" data-unit="desain">
                                Poster / Flyer Event (Rp 10.000 / desain)
                            </option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label fw-semibold text-dark small m-0">
                                Jumlah Unit/Slide:
                            </label>
                            <span id="qtyVal" class="fw-bold text-danger">5</span>
                        </div>
                        <input type="range" class="form-range" id="qtyInput"
                            min="1" max="50" value="5">
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold text-dark small d-block">
                            Opsi Revisi
                        </label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio"
                                name="revisionOption" id="revNormal" value="0" checked>
                            <label class="form-check-label small" for="revNormal">
                                Tanpa Revisi / Revisi ≤ 1 Jam (Gratis)
                            </label>
                        </div>
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="radio"
                                name="revisionOption" id="revExtra" value="2000">
                            <label class="form-check-label small" for="revExtra">
                                Revisi Lebih dari 1 Jam (+Rp 2.000)
                            </label>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="p-4 rounded-4 text-white shadow-sm"
                style="background-color: #237845;">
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
                    <h3 class="fw-bold m-0 text-warning" id="totalPriceTxt">
                        Rp 15.000
                    </h3>
                </div>

                <button type="button" id="submitOrderBtn"
                    class="btn w-100 fw-bold py-2 rounded-3 text-white shadow-sm"
                    style="background-color: #f06292; border: none;">
                    <i class="bi bi-whatsapp me-2"></i>
                    <span id="buttonText">Lanjutkan Pemesanan</span>
                </button>

                <small class="d-block text-center text-white-50 mt-2">
                    Pesanan akan disimpan sebelum WhatsApp dibuka.
                </small>
            </div>
        </div>
    </div>
</div>

<script>
const categorySelect = document.getElementById('categorySelect');
const qtyInput = document.getElementById('qtyInput');
const qtyVal = document.getElementById('qtyVal');
const revisionRadios = document.getElementsByName('revisionOption');

const basePriceTxt = document.getElementById('basePriceTxt');
const revisionPriceTxt = document.getElementById('revisionPriceTxt');
const totalPriceTxt = document.getElementById('totalPriceTxt');

const submitButton = document.getElementById('submitOrderBtn');
const buttonText = document.getElementById('buttonText');

function calculateTotal() {
    const unitPrice = Number(categorySelect.value);
    const qty = Number(qtyInput.value);

    qtyVal.textContent = qty;

    const basePrice = unitPrice * qty;

    let revisionFee = 0;

    for (const radio of revisionRadios) {
        if (radio.checked) {
            revisionFee = Number(radio.value);
            break;
        }
    }

    const total = basePrice + revisionFee;

    basePriceTxt.textContent = 'Rp ' + basePrice.toLocaleString('id-ID');
    revisionPriceTxt.textContent = 'Rp ' + revisionFee.toLocaleString('id-ID');
    totalPriceTxt.textContent = 'Rp ' + total.toLocaleString('id-ID');

    return { basePrice, revisionFee, total, qty };
}

categorySelect.addEventListener('change', calculateTotal);
qtyInput.addEventListener('input', calculateTotal);
revisionRadios.forEach(radio => {
    radio.addEventListener('change', calculateTotal);
});

calculateTotal();

// PROSES PEMESANAN DAN WHATSAPP WEB
submitButton.addEventListener('click', async function () {

    const customerName = document.getElementById('customerName').value.trim();
    const transactionDate = document.getElementById('transactionDate').value;

    if (!customerName) {
        alert('Mohon isi Nama Pemesan terlebih dahulu!');
        document.getElementById('customerName').focus();
        return;
    }

    if (!transactionDate) {
        alert('Mohon pilih tanggal transaksi!');
        document.getElementById('transactionDate').focus();
        return;
    }

    if (submitButton.disabled) return;

    const result = calculateTotal();

    const selectedOption = categorySelect.options[categorySelect.selectedIndex];

    const categoryName = selectedOption.dataset.name;
    const unitName = selectedOption.dataset.unit;

    const revisionStatus = result.revisionFee > 0
        ? 'Revisi > 1 Jam (+Rp 2.000)'
        : 'Tanpa Revisi / ≤ 1 Jam (Gratis)';

    const payload = {
        customer_name: customerName,
        transaction_date: transactionDate,
        category: categoryName,
        quantity: result.qty,
        unit: unitName,
        base_price: result.basePrice,
        revision_fee: result.revisionFee
    };

    // Siapkan tab WhatsApp saat klik pengguna agar tidak diblokir browser.
    const waTab = window.open('about:blank', '_blank');

    if (!waTab) {
        alert('Browser memblokir tab baru. Izinkan pop-up untuk website ini.');
        return;
    }

    submitButton.disabled = true;
    buttonText.textContent = 'Menyimpan Pesanan...';

    try {
        const response = await fetch('{{ route("order.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector(
                    'input[name="_token"]'
                ).value
            },
            body: JSON.stringify(payload)
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(
                data.message || 'Pesanan gagal disimpan.'
            );
        }

        const order = data.order;

        let text = `Halo *LenadovaStore*! Saya ingin pesan jasa desain:\n\n`;
        text += `🧾 *No. Order:* ${order.order_number}\n`;
        text += `👤 *Nama Pemesan:* ${customerName}\n`;
        text += `📅 *Tanggal Transaksi:* ${transactionDate}\n`;
        text += `📌 *Kategori:* ${categoryName}\n`;
        text += `🔢 *Jumlah Unit/Slide:* ${result.qty} ${unitName}\n`;
        text += `⏱️ *Opsi Revisi:* ${revisionStatus}\n\n`;
        text += `💰 *Total Estimasi:* Rp ${result.total.toLocaleString('id-ID')}\n\n`;
        text += `Mohon informasi langkah pembayaran selanjutnya. Terima kasih!`;

        const phoneNumber = '6285759121697';

        const waUrl = `https://web.whatsapp.com/send?phone=${phoneNumber}&text=${encodeURIComponent(text)}`;

        waTab.location.href = waUrl;

        alert('Pesanan berhasil disimpan! WhatsApp Web akan dibuka.');

    } catch (error) {
        waTab.close();

        console.error('Kesalahan pemesanan:', error);

        alert(
            'Pesanan gagal disimpan ke database.\n' +
            error.message +
            '\nSilakan coba kembali.'
        );

    } finally {
        submitButton.disabled = false;
        buttonText.textContent = 'Lanjutkan Pemesanan';
    }
});
</script>
@endsection
