@extends('layouts.app')

@section('content')
<style>
@media print {
    nav, .navbar, .no-print { display: none !important; }
    body { background: #fff !important; }
    .container { max-width: 100% !important; width: 100% !important; padding: 0 !important; }
    .print-header { display: block !important; }
}
.print-header { display: none; }
</style>

<div class="container py-4">
    <div class="print-header text-center border-bottom pb-3 mb-4">
        <h3 class="fw-bold">LENADOVASTORE — LAPORAN ORDER</h3>
        <p>Dicetak pada: <span id="printDate"></span></p>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
        <div>
            <h3 class="fw-bold text-dark m-0">📑 Riwayat Order & Jurnal Akuntansi</h3>
            <p class="text-muted small m-0">Pencatatan transaksi pesanan tersimpan dalam database.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button onclick="downloadPDF()" class="btn text-white btn-sm fw-semibold rounded-3 px-3" style="background-color:#e91e63;">
                <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF
            </button>
            <button onclick="exportToCSV()" class="btn btn-success btn-sm fw-semibold rounded-3 px-3">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (CSV)
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="p-4 rounded-4 text-white shadow-sm h-100" style="background:linear-gradient(135deg,#237845,#195932);">
                <span class="small text-white-50">Pendapatan Lunas</span>
                <h4 class="fw-bold text-warning">Rp {{ number_format($totalPendapatan,0,',','.') }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted">Total Pesanan</span>
                <h4 class="fw-bold">{{ $orders->count() }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted">Pesanan Lunas</span>
                <h4 class="fw-bold text-success">{{ $statusLunasCount }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-white p-4 rounded-4 shadow-sm border h-100">
                <span class="small text-muted">Pesanan Pending</span>
                <h4 class="fw-bold text-warning">{{ $statusPendingCount }}</h4>
            </div>
        </div>
    </div>

    <div class="bg-white p-4 rounded-4 shadow-sm border">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark m-0">📒 Daftar Transaksi Pesanan</h5>
            <span class="badge bg-light text-dark border">Database MySQL</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light small">
                    <tr>
                        <th>No. Bukti</th>
                        <th>Tanggal</th>
                        <th>Pemesan</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="no-print">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold text-success">{{ $order->order_number }}</td>
                        <td>{{ $order->transaction_date->format('d/m/Y') }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->category }}</td>
                        <td>{{ $order->quantity }} {{ $order->unit }}</td>
                        <td class="fw-semibold">Rp {{ number_format($order->total,0,',','.') }}</td>
                        <td>
                            <span class="badge {{ $order->status === 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="no-print">
                            <form action="{{ route('history.destroy',$order->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            Belum ada transaksi pesanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function downloadPDF() {
    document.getElementById('printDate').textContent =
        new Date().toLocaleString('id-ID');
    window.print();
}

function exportToCSV() {
    let rows = [['No Bukti','Tanggal','Pemesan','Kategori','Jumlah','Total','Status']];

    @foreach($orders as $order)
    rows.push([
        @json($order->order_number),
        @json($order->transaction_date->format('d/m/Y')),
        @json($order->customer_name),
        @json($order->category),
        @json($order->quantity . ' ' . $order->unit),
        @json($order->total),
        @json($order->status)
    ]);
    @endforeach

    let csv = rows.map(row =>
        row.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(',')
    ).join('\n');

    let link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob(['\uFEFF' + csv], {type:'text/csv;charset=utf-8;'}));
    link.download = 'Laporan_LenadovaStore.csv';
    link.click();
    URL.revokeObjectURL(link.href);
}
</script>
@endsection
