@extends('layouts.app')

@section('content')
<div class="container py-4">
    
    <!-- HEADER & ACTION BUTTONS -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="bi bi-clock-history me-2 text-danger"></i>Laporan Riwayat Transaksi</h3>
            <p class="text-muted small m-0">Pantau rekapitulasi keuangan dan status pengerjaan proyek desain Anda.</p>
        </div>
        <!-- TOMBOL EXPORT / DOWNLOAD -->
        <div class="d-flex gap-2">
            <button onclick="exportCSV()" class="btn btn-outline-success rounded-3 fw-semibold small shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-filetype-csv fs-5"></i> Download CSV
            </button>
            <button onclick="exportPDF()" class="btn btn-danger rounded-3 fw-semibold small shadow-sm d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-pdf fs-5"></i> Download PDF
            </button>
        </div>
    </div>

    <!-- PESAN SUKSES SETELAH HAPUS -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 1. TABEL REKAPITULASI PEMASUKAN / PENGELUARAN BULANAN -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="glass-card p-4 rounded-4 shadow-sm bg-white border">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-graph-up-arrow me-2 text-success"></i>Rekapitulasi Bulanan (Oktober 2026)</h5>
                
                <div class="row text-center g-3">
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Total Pemasukan (Lunas)</span>
                            <h5 class="fw-bold text-success m-0">Rp {{ number_format($subtotal, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Total Biaya Admin</span>
                            <h5 class="fw-bold text-primary m-0">Rp {{ number_format($biayaAdmin, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Status Lunas</span>
                            <h5 class="fw-bold text-success m-0">
                                {{ collect($orders)->where('status_pembayaran', 'Lunas')->count() }} Transaksi
                            </h5>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="p-3 bg-light rounded-3 border">
                            <span class="text-muted small d-block mb-1">Status Pending</span>
                            <h5 class="fw-bold text-warning m-0">
                                {{ collect($orders)->where('status_pembayaran', 'Pending')->count() }} Transaksi
                            </h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. TABEL DETAIL TRANSAKSI -->
    <div class="glass-card p-4 rounded-4 shadow-sm bg-white border" id="areaLaporan">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0"><i class="bi bi-receipt-cutoff me-2 text-danger"></i>Rincian Transaksi</h5>
            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small">Total: {{ count($orders) }} Item</span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0" id="tabelRiwayat">
                <thead class="border-bottom text-muted small">
                    <tr>
                        <th class="py-3">ID Order</th>
                        <th class="py-3">Kategori</th>
                        <th class="py-3">Judul Project</th>
                        <th class="py-3">Tanggal</th>
                        <th class="py-3">Nominal</th>
                        <th class="py-3">Pembayaran</th>
                        <th class="py-3">Pengerjaan</th>
                        <th class="py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $item)
                    <tr class="border-bottom">
                        <td class="fw-bold text-dark">{{ $item['order_id'] }}</td>
                        <td>
                            <span class="badge bg-pink-soft text-danger fw-normal px-2 py-1 rounded-pill small">
                                {{ $item['category'] }}
                            </span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $item['item'] }}</td>
                        <td class="text-secondary small">{{ $item['date'] }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td>
                            @if($item['status_pembayaran'] == 'Lunas')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 rounded-pill small">
                                    <i class="bi bi-check-circle-fill me-1"></i>Lunas
                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 rounded-pill small">
                                    <i class="bi bi-clock-history me-1"></i>Pending
                                </span>
                            @endif
                        </td>
                        <td>
                            @if($item['status_pengerjaan'] == 'Selesai')
                                <span class="badge bg-success px-3 py-1 rounded-pill small">Selesai</span>
                            @elseif($item['status_pengerjaan'] == 'Sedang Didesain')
                                <span class="badge bg-warning text-dark px-3 py-1 rounded-pill small">Sedang Didesain</span>
                            @else
                                <span class="badge bg-secondary px-3 py-1 rounded-pill small">Pending</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2 align-items-center">
                                @if($item['status_pengerjaan'] == 'Selesai')
                                    <button onclick="alert('Mengunduh berkas hasil desain...')" class="btn btn-pink btn-sm px-3 rounded-pill fw-bold shadow-sm">
                                        <i class="bi bi-download me-1"></i>Hasil
                                    </button>
                                @else
                                    <button onclick="alert('Project {{ $item['order_id'] }} dalam proses pengerjaan.')" class="btn btn-outline-success btn-sm px-3 rounded-pill fw-semibold">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </button>
                                @endif

                                <!-- TOMBOL HAPUS TRANSAKSI -->
                                <form action="{{ route('history.destroy', $item['id']) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi {{ $item['order_id'] }} ini?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm px-2 rounded-pill fw-semibold" title="Hapus Transaksi">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i> Belum ada data riwayat transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- JAVASCRIPT FITUR DOWNLOAD REKAP (CSV & PRINT/PDF) -->
<script>
// 1. Fungsi Export Ke CSV
function exportCSV() {
    let rows = [
        ["ID Order", "Kategori", "Judul Project", "Tanggal", "Nominal", "Pembayaran", "Status Pengerjaan"]
    ];

    @foreach($orders as $item)
        rows.push([
            "{{ $item['order_id'] }}",
            "{{ $item['category'] }}",
            "{{ $item['item'] }}",
            "{{ $item['date'] }}",
            "{{ $item['price'] }}",
            "{{ $item['status_pembayaran'] }}",
            "{{ $item['status_pengerjaan'] }}"
        ]);
    @endforeach

    let csvContent = "data:text/csv;charset=utf-8," 
        + rows.map(e => e.map(val => `"${val}"`).join(",")).join("\n");

    let encodedUri = encodeURI(csvContent);
    let link = document.createElement("a");
    link.setAttribute("href", encodedUri);
    link.setAttribute("download", "Rekap_Laporan_LenadovaStore.csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// 2. Fungsi Export Ke PDF (Via Mode Cetak Browser)
function exportPDF() {
    window.print();
}
</script>

<!-- STYLE KHUSUS PRINT PDF -->
<style>
@media print {
    body * {
        visibility: hidden;
    }
    #areaLaporan, #areaLaporan * {
        visibility: visible;
    }
    #areaLaporan {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
}
</style>
@endsection