<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreController extends Controller
{
    // 1. Data Sentral Transaksi yang Menggunakan Session (Agar bisa Dihapus)
    private function getOrderData()
    {
        // Jika session orders belum ada, buatkan data awal (dummy)
        if (!session()->has('orders')) {
            $initialOrders = [
                [
                    'id' => 1,
                    'order_id' => '#LND-8821',
                    'date' => '30 Okt 2026',
                    'item' => 'Pitch Deck Startup GreenTech',
                    'category' => 'PPT Template',
                    'qty' => 1,
                    'price' => 15000,
                    'status_pengerjaan' => 'Sedang Didesain',
                    'status_pembayaran' => 'Lunas'
                ],
                [
                    'id' => 2,
                    'order_id' => '#LND-8790',
                    'date' => '28 Okt 2026',
                    'item' => 'Poster Event Music Festival',
                    'category' => 'Poster',
                    'qty' => 1,
                    'price' => 10000,
                    'status_pengerjaan' => 'Selesai',
                    'status_pembayaran' => 'Lunas'
                ],
                [
                    'id' => 3,
                    'order_id' => '#LND-8755',
                    'date' => '25 Okt 2026',
                    'item' => 'Social Media Feed Branding',
                    'category' => 'Social Media',
                    'qty' => 1,
                    'price' => 25000,
                    'status_pengerjaan' => 'Selesai',
                    'status_pembayaran' => 'Lunas'
                ],
                [
                    'id' => 4,
                    'order_id' => '#LND-8712',
                    'date' => '20 Okt 2026',
                    'item' => 'Company Profile Presentation',
                    'category' => 'PPT Template',
                    'qty' => 1,
                    'price' => 30000,
                    'status_pengerjaan' => 'Menunggu Pembayaran',
                    'status_pembayaran' => 'Pending'
                ],
            ];
            session(['orders' => $initialOrders]);
        }

        return session('orders', []);
    }

    public function login()
    {
        return view('auth.login');
    }

    public function dashboard()
    {
        $transactions = $this->getOrderData();

        $totalPemasukan = 0;
        $totalTransaksiLunas = 0;

        foreach ($transactions as $trx) {
            if ($trx['status_pembayaran'] === 'Lunas') {
                $totalPemasukan += $trx['price'] * $trx['qty'];
                $totalTransaksiLunas++;
            }
        }

        $totalTransaksi = count($transactions);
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
        $categories = [
            ['name' => 'Slide Presentasi / PPT', 'price' => 3000, 'unit' => 'slide'],
            ['name' => 'Poster / Flyer Event', 'price' => 10000, 'unit' => 'desain'],
        ];

        $complexities = [
            ['level' => 'Standar / Minimalis', 'multiplier' => 1.0, 'desc' => 'Tanpa biaya tambahan'],
            ['level' => 'Medium', 'multiplier' => 1.25, 'desc' => '+25% elemen infografis'],
            ['level' => 'Tinggi / Custom Illustration', 'multiplier' => 1.5, 'desc' => '+50% aset khusus'],
        ];

        $adminFee = 1000;

        return view('store.order', compact('categories', 'complexities', 'adminFee'));
    }

    public function history()
    {
        $orders = $this->getOrderData();

        $subtotal = 0;
        $statusLunasCount = 0;
        $statusPendingCount = 0;

        foreach ($orders as $order) {
            if ($order['status_pembayaran'] === 'Lunas') {
                $subtotal += ($order['qty'] * $order['price']);
                $statusLunasCount++;
            } else {
                $statusPendingCount++;
            }
        }

        $biayaAdmin = count($orders) > 0 ? 1000 : 0;
        $totalPendapatan = $subtotal;

        return view('store.history', compact('orders', 'subtotal', 'biayaAdmin', 'totalPendapatan', 'statusLunasCount', 'statusPendingCount'));
    }

    // 2. Fitur Hapus Transaksi
    public function destroyOrder($id)
    {
        $orders = $this->getOrderData();

        // Filter array: buang item yang ID-nya cocok dengan yang ingin dihapus
        $filteredOrders = array_filter($orders, function ($item) use ($id) {
            return $item['id'] != $id;
        });

        // Simpan kembali array baru ke Session
        session(['orders' => array_values($filteredOrders)]);

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }
}