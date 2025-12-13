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
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kategori')->constrained(
                table: 'kategoriobats'
            )->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('slug');
            $table->string('path_obat');
            $table->string('nama_obat');
            $table->integer('stok_obat');
            $table->bigInteger('harga_obat');
            $table->text('description_obat');
            $table->string('kandungan_zat_aktif');
            $table->string('indikasi_sakit');
            $table->string('dosis');
            $table->string('produksi');
            $table->datetime('tanggal_expired');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};