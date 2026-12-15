<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function dashboard()
    {
        // Pendapatan hanya dari pesanan yang sudah lunas
        $totalPemasukan = Order::where('status', 'Lunas')->sum('total');

        $totalTransaksi = Order::count();

        $totalTransaksiLunas = Order::where('status', 'Lunas')->count();

        $rataRataPengeluaran = $totalTransaksiLunas > 0
            ? $totalPemasukan / $totalTransaksiLunas
            : 0;

        return view('store.dashboard', compact(
            'totalPemasukan',
            'totalTransaksi',
            'totalTransaksiLunas',
            'rataRataPengeluaran'
        ));
    }

    public function catalog()
    {
        $designs = [
            [
                'id' => 1,
                'title' => 'Minimalist Pitch Deck Vol. 1',
                'category' => 'PPT Template',
                'price' => 'Rp 3.000',
                'rating' => 4.9,
                'slides' => '1 Slide',
                'color' => 'Pink & Emerald Accent',
                'image' => 'https://res.cloudinary.com/fj8k2l5z/image/upload/f_auto,q_auto/WhatsApp_Image_2026-10-30_at_23.57.36'
            ],
            [
                'id' => 2,
                'title' => 'Creative Event Poster Pack',
                'category' => 'Poster & Flyer',
                'price' => 'Rp 10.000',
                'rating' => 4.8,
                'slides' => 'High Res PNG/PSD',
                'color' => 'Soft Pastel',
                'image' => 'https://res.cloudinary.com/fj8k2l5z/image/upload/f_auto,q_auto/WhatsApp_Image_2026-10-30_at_23.57.36_1'
            ]
        ];

        return view('store.catalog', compact('designs'));
    }

    public function order()
    {
        return view('store.order');
    }

    public function storeOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'category' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'unit' => 'required|string|max:30',
            'base_price' => 'required|integer|min:0',
            'revision_fee' => 'required|integer|min:0',
        ]);

        $total = $validated['base_price'] + $validated['revision_fee'];

        $order = DB::transaction(function () use ($validated, $total) {
            return Order::create([
                ...$validated,
                'order_number' => 'INV-' . strtoupper(uniqid()),
                'total' => $total,
                'status' => 'Masuk / Diproses',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil disimpan.',
            'order' => $order,
        ]);
    }

    public function history()
    {
        $orders = Order::orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        // Perhitungan seluruh pesanan
        $totalRevenue = $orders->sum('total');
        $totalRevision = $orders->sum('revision_fee');
        $totalDesign = $orders->sum('base_price');
        $totalOrders = $orders->count();

        $avgOrder = $totalOrders > 0
            ? round($totalRevenue / $totalOrders)
            : 0;

        // Pendapatan yang benar-benar sudah dibayar
        $totalPendapatan = Order::where('status', 'Lunas')->sum('total');

        $subtotal = $totalPendapatan;
        $biayaAdmin = $orders->isNotEmpty() ? 1000 : 0;

        $statusLunasCount = Order::where('status', 'Lunas')->count();
        $statusPendingCount = Order::where('status', '!=', 'Lunas')->count();

        return view('store.history', compact(
            'orders',
            'totalRevenue',
            'totalRevision',
            'totalDesign',
            'totalOrders',
            'avgOrder',
            'totalPendapatan',
            'subtotal',
            'biayaAdmin',
            'statusLunasCount',
            'statusPendingCount'
        ));
    }

    // Centang dan batalkan status pembayaran
    public function togglePayment($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'status' => $order->status === 'Lunas'
                ? 'Masuk / Diproses'
                : 'Lunas',
        ]);

        return redirect()->back()->with(
            'success',
            'Status pembayaran berhasil diperbarui!'
        );
    }

    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return redirect()->back()->with(
            'success',
            'Transaksi berhasil dihapus!'
        );
    }

    public function clearAllOrders()
    {
        Order::query()->delete();

        return redirect()->back()->with(
            'success',
            'Seluruh jurnal transaksi berhasil dikosongkan!'
        );
    }
}
