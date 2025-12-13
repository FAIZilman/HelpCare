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
        Schema::create('specializations', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama spesialisasi (misalnya: "Dokter Umum", "Dokter Gigi", dll)
            $table->text('description')->nullable(); // Deskripsi mengenai spesialisasi (opsional)
            $table->string('slug')->unique(); // Slug untuk URL-friendly (misalnya: "dokter-umum", "dokter-gigi")
            $table->string('path_icon')->nullable(); // Icon untuk spesialisasi, bisa berupa path ke gambar (opsional)
            $table->boolean('active')->default(true); // Status spesialisasi apakah aktif atau tidak
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specializations');
    }
};