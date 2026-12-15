@extends('layouts.app')

@section('content')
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

    <div class="print-header text-center border-bottom pb-3 mb-4">
        <h3 class="fw-bold m-0">LENADOVASTORE — LAPORAN JURNAL & KEUANGAN</h3>
        <p class="small text-muted m-0">
            Jasa Desain Grafis, Slide Presentasi & Asset Kreatif |
            Dicetak pada: <span id="printDate"></span>
        </p>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
        <div>
            <h3 class="fw-bold text-dark m-0">📑 Riwayat Order & Jurnal Akuntansi</h3>
            <p class="text-muted small m-0">
                Pencatatan otomatis arus kas masuk, kode akun pendapatan, dan laporan PDF/Excel.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <button onclick="downloadPDF()" class="btn text-white btn-sm fw-semibold rounded-3 px-3 shadow-sm" style="background-color: #e91e63;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
            </button>

            <button onclick="exportToCSV()" class="btn btn-success btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
            </button>

            <form action="{{ route('history.clear') }}" method="POST"
                  onsubmit="return confirm('Yakin ingin mengosongkan seluruh jurnal transaksi? Data pesanan di database juga akan terhapus.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold rounded-3 px-3">
                    <i class="bi bi-trash me-1"></i> Kosongkan
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- RINGKASAN AKUNTANSI -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="p-4 rounded-4 text-white shadow-sm h-100" style="background: linear-gradient(135deg, #237845 0%, #195932 100%);">
                <span class="small text-white-50 d-block mb-1">Saldo Kas / Omzet (1-101)</span>
                <h4 class="fw-bold text-warning m-0">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </h4>
                <small class="text-white-50" style="font-size: 11px;">Total Debit Kas Masuk</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Pendapatan Desain (4-101)</span>
                <h4 class="fw-bold text-dark m-0">
                    Rp {{ number_format($totalDesign, 0, ',', '.') }}
                </h4>
                <small class="text-muted" style="font-size: 11px;">Pendapatan Utama Jasa</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Pendapatan Revisi (4-102)</span>
                <h4 class="fw-bold text-success m-0">
                    Rp {{ number_format($totalRevision, 0, ',', '.') }}
                </h4>
                <small class="text-muted" style="font-size: 11px;">Tambahan Revisi > 1 Jam</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted d-block mb-1">Total Volume Order</span>
                <h4 class="fw-bold m-0" style="color: #e91e63;">
                    {{ $totalOrders }} Pesanan
                </h4>
                <small class="text-muted" style="font-size: 11px;">
                    Rata-rata: Rp {{ number_format($avgOrder, 0, ',', '.') }}
                </small>
            </div>
        </div>

    </div>

    <!-- TABEL JURNAL -->
    <div class="bg-white p-4 rounded-4 shadow-sm border">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0">📒 Buku Besar & Jurnal Transaksi Otomatis</h5>
            <span class="badge bg-light text-dark border small">Standar Akuntansi UMKM</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="accountingTable">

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

                    @php
                        $runningBalance = 0;
                    @endphp

                    @forelse($orders as $order)

                        @php
                            $nominal = (int) $order->total;
                            $runningBalance += $nominal;

                            $hasRevision = (int) $order->revision_fee > 0;
                            $accountCode = $hasRevision ? '4-101 & 4-102' : '4-101';
                        @endphp

                        <tr>
                            <td class="fw-bold text-success">
                                {{ $order->order_number }}
                            </td>

                            <td data-export-date="{{ $order->transaction_date->format('d/m/Y') }}">
                                {{ $order->transaction_date->format('d/m/Y') }}
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ $order->created_at?->format('H:i') ?? '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ $order->customer_name }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ $order->category }} ({{ $order->quantity }} {{ $order->unit }})
                                    @if($hasRevision)
                                        + Revisi >1 Jam
                                    @endif
                                </div>
                            </td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $accountCode }}
                                </span>
                            </td>

                            <td class="text-success fw-semibold">
                                Rp {{ number_format($nominal, 0, ',', '.') }}
                            </td>

                            <td class="text-primary fw-semibold">
                                Rp {{ number_format($nominal, 0, ',', '.') }}
                            </td>

                            <td class="fw-bold text-dark">
                                Rp {{ number_format($runningBalance, 0, ',', '.') }}
                            </td>

                            <td class="text-center no-print">
                                <div class="d-flex justify-content-center align-items-center gap-2">

                                    <!-- CHECKBOX PEMBAYARAN -->
                                    <form action="{{ route('history.payment', $order->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <label class="small fw-semibold text-nowrap"
                                               style="cursor:pointer;">
                                            <input
                                                type="checkbox"
                                                {{ $order->status === 'Lunas' ? 'checked' : '' }}
                                                onchange="this.form.submit()">
                                            Lunas
                                        </label>
                                    </form>

                                    <!-- HAPUS TRANSAKSI -->
                                    <form action="{{ route('history.destroy', $order->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus jurnal transaksi ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger rounded-2"
                                                title="Hapus Jurnal">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                Belum ada jurnal transaksi tercatat. Silakan input pesanan di menu
                                <strong>Form Pemesanan</strong>.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                @if($orders->isNotEmpty())
                    <tfoot class="table-light fw-bold small">
                        <tr>
                            <td colspan="4" class="text-end">TOTAL MUTASI JURNAL:</td>

                            <td class="text-success">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </td>

                            <td class="text-success">
                                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                            </td>

                            <td class="text-dark">
                                Rp {{ number_format($runningBalance, 0, ',', '.') }}
                            </td>

                            <td class="no-print"></td>
                        </tr>
                    </tfoot>
                @endif

            </table>
        </div>
    </div>
</div>

<script>
function downloadPDF() {
    const now = new Date().toLocaleString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });

    document.getElementById('printDate').textContent = now;
    window.print();
}

function exportToCSV() {
    const table = document.getElementById('accountingTable');
    const rows = [];

    rows.push([
        'No Bukti',
        'Tanggal',
        'Nama Pemesan',
        'Kategori dan Jumlah',
        'Kode Akun',
        'Debit Kas (Rp)',
        'Kredit Pendapatan (Rp)',
        'Saldo Kas (Rp)'
    ]);

    table.querySelectorAll('tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');

        if (cells.length < 8) return;

        rows.push([
            cells[0].innerText.trim(),
            cells[1].dataset.exportDate || cells[1].innerText.trim(),
            cells[2].querySelector('.fw-semibold')?.innerText.trim() || '',
            cells[2].querySelector('.text-muted')?.innerText.trim() || '',
            cells[3].innerText.trim(),
            cells[4].innerText.replace(/[^\d]/g, ''),
            cells[5].innerText.replace(/[^\d]/g, ''),
            cells[6].innerText.replace(/[^\d]/g, '')
        ]);
    });

    if (rows.length === 1) {
        alert('Belum ada data transaksi untuk di-export.');
        return;
    }

    const csvContent = '\uFEFF' + rows.map(row =>
        row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(',')
    ).join('\n');

    const blob = new Blob([csvContent], {
        type: 'text/csv;charset=utf-8;'
    });

    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);

    link.href = url;
    link.download = 'Laporan_Akuntansi_LenadovaStore.csv';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);

    URL.revokeObjectURL(url);
}
</script>
@endsection
