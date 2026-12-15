<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Identitas transaksi
            $table->string('order_number')->unique();

            // Tanggal transaksi yang dipilih pengguna
            $table->date('transaction_date')->index();

            // Informasi pemesan
            $table->string('customer_name');
            $table->string('category');
            $table->unsignedInteger('quantity');
            $table->string('unit', 30);

            // Rincian keuangan
            $table->unsignedBigInteger('base_price');
            $table->unsignedBigInteger('revision_fee')->default(0);
            $table->unsignedBigInteger('total');

            // Status pesanan
            $table->string('status')->default('Masuk / Diproses');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
