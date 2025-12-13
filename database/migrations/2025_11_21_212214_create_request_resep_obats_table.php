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
        Schema::create('request_resep_obats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_pasien')->constrained(
                table: 'users',
                column: 'id'
            )->onDelete('cascade');
            $table->text('keluhan');
            $table->text('alasan_permintaan')->nullable(true);
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak']);
            $table->text('catatan_dokter')->nullable(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_resep_obats');
    }
};