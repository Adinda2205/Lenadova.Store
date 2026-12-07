@extends('layouts.app')

@section('content')
<!-- STYLE KHUSUS AGAR SAAT DOWNLOAD PDF TAMPILAN BERSIH SEPERTI LAPORAN RESMI -->
<style>
@media print {
    nav, .navbar, .no-print {
        display: none !important;
    }
    body {
        background: #fff !important;
    }
    .container {
        max-width: 100% !important;
        width: 100% !important;
        padding: 0 !important;
    }
    .print-header {
        display: block !important;
    }
}
.print-header {
    display: none;
}
</style>

<div class="container py-4">
    <!-- KOP SURAT KHUSUS CETAK PDF -->
    <div class="print-header text-center border-bottom pb-3 mb-4">
        <h3 class="fw-bold m-0">LENADOVASTORE — LAPORAN JURNAL & KEUANGAN</h3>
        <p class="small text-muted m-0">Jasa Desain Grafis, Slide Presentasi & Asset Kreatif | Dicetak pada: <span id="printDate"></span></p>
    </div>

    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
        <div>
            <h3 class="fw-bold text-dark m-0">📑 Riwayat Order & Jurnal Akuntansi</h3>
            <p class="text-muted small m-0">Pencatatan otomatis arus kas masuk, kode akun pendapatan, dan laporan PDF/Excel.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button onclick="downloadPDF()" class="btn text-white btn-sm fw-semibold rounded-3 px-3 shadow-sm" style="background-color: #e91e63;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
            </button>
            <button onclick="exportToCSV()" class="btn btn-success btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
            </button>
            <button onclick="clearAllTransactions()" class="btn btn-outline-danger btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-trash me-1"></i> Kosongkan
            </button>
        </div>
    </div>

    <!-- RINGKASAN AKUNTANSI (4 KARTU) -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-4 rounded-4 text-white shadow-sm h-100" style="background: linear-gradient(135deg, #237845 0%, #195932 100%);">
                <span class="small text-white-50 d-block mb-1">Saldo Kas / Omzet (1-101)</span>
                <h4 class="fw-bold text-warning m-0" id="reportTotalRevenue">Rp 0</h4>
                <small class="text-white-50" style="font-size: 11px;">Total Debit Kas Masuk</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Pendapatan Desain (4-101)</span>
                <h4 class="fw-bold text-dark m-0" id="reportDesignRevenue">Rp 0</h4>
                <small class="text-muted" style="font-size: 11px;">Pendapatan Utama Jasa</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Pendapatan Revisi (4-102)</span>
                <h4 class="fw-bold text-success m-0" id="reportRevisionRevenue">Rp 0</h4>
                <small class="text-muted" style="font-size: 11px;">Tambahan Revisi > 1 Jam</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Total Volume Order</span>
                <h4 class="fw-bold m-0" style="color: #e91e63;" id="reportTotalOrders">0 Pesanan</h4>
                <small class="text-muted" style="font-size: 11px;" id="reportAvgText">Rata-rata: Rp 0</small>
            </div>
        </div>
    </div>

    <!-- TABEL JURNAL TRANSAKSI & BUKU BESAR -->
    <div class="bg-white p-4 rounded-4 shadow-sm border">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0">📒 Buku Besar & Jurnal Transaksi Otomatis</h5>
            <span class="badge bg-light text-dark border small">Standar Akuntansi UMKM</span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted">
                    <tr>
                        <th>No. Bukti</th>
                        <th>Tanggal</th>
                        <th>Keterangan / Pemesan</th>
                        <th>Kode Akun</th>
                        <th>Debit (Kas)</th>
                        <th>Kredit (Pendapatan)</th>
                        <th>Saldo Kas</th>
                        <th class="text-center no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody id="transactionTableBody" class="small">
                    <!-- Otomatis diisi oleh JavaScript -->
                </tbody>
                <tfoot class="table-light fw-bold small" id="accountingFooter" style="display: none;">
                    <tr>
                        <td colspan="4" class="text-end">TOTAL MUTASI JURNAL:</td>
                        <td class="text-success" id="footTotalDebit">Rp 0</td>
                        <td class="text-success" id="footTotalCredit">Rp 0</td>
                        <td class="text-dark" id="footFinalBalance">Rp 0</td>
                        <td class="no-print"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<script>
function renderFinancialReport() {
    const transactions = JSON.parse(localStorage.getItem('lenadova_transactions')) || [];
    const tbody = document.getElementById('transactionTableBody');
    const footer = document.getElementById('accountingFooter');

    let totalRevenue = 0;
    let totalRevision = 0;
    let totalDesign = 0;

    transactions.forEach(item => {
        const total = parseInt(item.total) || 0;
        const revFee = (item.revision && item.revision.includes('2.000')) ? 2000 : 0;
        totalRevenue += total;
        totalRevision += revFee;
        totalDesign += (total - revFee);
    });

    const totalOrders = transactions.length;
    const avgOrder = totalOrders > 0 ? Math.round(totalRevenue / totalOrders) : 0;

    document.getElementById('reportTotalRevenue').textContent = "Rp " + totalRevenue.toLocaleString('id-ID');
    document.getElementById('reportDesignRevenue').textContent = "Rp " + totalDesign.toLocaleString('id-ID');
    document.getElementById('reportRevisionRevenue').textContent = "Rp " + totalRevision.toLocaleString('id-ID');
    document.getElementById('reportTotalOrders').textContent = totalOrders + " Pesanan";
    document.getElementById('reportAvgText').textContent = "Rata-rata: Rp " + avgOrder.toLocaleString('id-ID');

    tbody.innerHTML = '';

    if (transactions.length === 0) {
        footer.style.display = 'none';
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                    Belum ada jurnal transaksi tercatat. Silakan input pesanan di menu <strong>Form Pemesanan</strong>.
                </td>
            </tr>
        `;
        return;
    }

    footer.style.display = 'table-footer-group';
    document.getElementById('footTotalDebit').textContent = "Rp " + totalRevenue.toLocaleString('id-ID');
    document.getElementById('footTotalCredit').textContent = "Rp " + totalRevenue.toLocaleString('id-ID');
    document.getElementById('footFinalBalance').textContent = "Rp " + totalRevenue.toLocaleString('id-ID');

    // Hitung saldo berjalan dari transaksi terlama ke terbaru
    const reversed = [...transactions].reverse();
    let runningBalance = 0;
    const rowsWithBalance = reversed.map(item => {
        const nominal = parseInt(item.total) || 0;
        runningBalance += nominal;
        return { ...item, runningBalance };
    }).reverse();

    rowsWithBalance.forEach((item, index) => {
        const hasRevision = item.revision && item.revision.includes('2.000');
        const accountCode = hasRevision ? '4-101 & 4-102' : '4-101';
        const nominal = parseInt(item.total) || 0;

        tbody.innerHTML += `
            <tr>
                <td class="fw-bold text-success">${item.id}</td>
                <td>${item.date}</td>
                <td>
                    <div class="fw-semibold text-dark">${item.customerName}</div>
                    <div class="text-muted" style="font-size: 11px;">${item.category} (${item.qty}) ${hasRevision ? '+ Revisi >1 Jam' : ''}</div>
                </td>
                <td><span class="badge bg-light text-dark border">${accountCode}</span></td>
                <td class="text-success fw-semibold">Rp ${nominal.toLocaleString('id-ID')}</td>
                <td class="text-primary fw-semibold">Rp ${nominal.toLocaleString('id-ID')}</td>
                <td class="fw-bold text-dark">Rp ${item.runningBalance.toLocaleString('id-ID')}</td>
                <td class="text-center no-print">
                    <button onclick="deleteSingleTransaction(${index})" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus Jurnal">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function deleteSingleTransaction(index) {
    if (!confirm('Hapus baris jurnal transaksi ini?')) return;
    const transactions = JSON.parse(localStorage.getItem('lenadova_transactions')) || [];
    transactions.splice(index, 1);
    localStorage.setItem('lenadova_transactions', JSON.stringify(transactions));
    renderFinancialReport();
}

function clearAllTransactions() {
    if (!confirm('Yakin ingin mengosongkan seluruh jurnal transaksi dan mereset saldo ke Rp 0?')) return;
    localStorage.removeItem('lenadova_transactions');
    renderFinancialReport();
}

function downloadPDF() {
    const now = new Date().toLocaleDateString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });
    document.getElementById('printDate').textContent = now;
    window.print();
}

function exportToCSV() {
    const transactions = JSON.parse(localStorage.getItem('lenadova_transactions')) || [];
    if (transactions.length === 0) {
        alert('Belum ada data transaksi untuk di-export.');
        return;
    }

    let csvContent = "data:text/csv;charset=utf-8,";
    csvContent += "No Bukti,Tanggal,Nama Pemesan,Kategori,Jumlah,Revisi,Kode Akun,Debit Kas (Rp),Kredit Pendapatan (Rp)\n";

    transactions.forEach(t => {
        const kode = (t.revision && t.revision.includes('2.000')) ? '4-101 & 4-102' : '4-101';
        csvContent += `"${t.id}","${t.date}","${t.customerName}","${t.category}","${t.qty}","${t.revision}","${kode}",${t.total},${t.total}\n`;
    });

    const encodedUri = encodeURI(csvContent);
    const link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Laporan_Akuntansi_LenadovaStore.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

document.addEventListener('DOMContentLoaded', renderFinancialReport);
</script>
@endsection