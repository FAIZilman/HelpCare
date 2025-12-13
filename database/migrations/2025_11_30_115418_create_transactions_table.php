<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users', 'id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('alamat_lengkap');
            $table->string('provinsi');
            $table->string('kota/kabupaten');
            $table->string('kode_pos')->nullable(true);
            $table->string('pengiriman')->default('reguler');
            $table->string('metode_pembayaran')->default('cod');
            $table->enum('tipe_transaksi', ['checkout', 'buy_now']); // ★ inilah pembeda utama
            $table->integer('total_bayar');
            $table->string('status_pembayaran')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};