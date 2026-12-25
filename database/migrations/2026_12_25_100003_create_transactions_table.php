<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('transaction_id');
            $table->foreignId('user_id')->constrained('users', 'user_id')->cascadeOnDelete();
            $table->unsignedInteger('ticket_id');
            $table->unsignedInteger('promo_id')->nullable();
            $table->string('kode_booking')->unique();
            $table->date('tanggal_pemesanan');
            $table->integer('jumlah_tiket');
            $table->integer('harga_satuan');
            $table->integer('subtotal');
            $table->integer('diskon')->default(0);
            $table->integer('total_bayar');
            $table->string('asal_universitas')->nullable();
            $table->string('nomor_mahasiswa')->nullable();
            $table->string('bukti_pembayaran')->nullable();
            $table->enum('status', ['pending', 'paid', 'expired', 'cancelled'])->default('pending');
            $table->timestamps();

            $table->foreign('ticket_id')->references('ticket_id')->on('tickets')->cascadeOnDelete();
            $table->foreign('promo_id')->references('promo_id')->on('promos')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
