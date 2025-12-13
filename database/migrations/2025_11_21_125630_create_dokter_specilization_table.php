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
        Schema::create('dokter_specilization', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Menghubungkan dengan pengguna (dokter)
            $table->foreignId('specialization_id')->constrained('specializations')->onDelete('cascade'); // Menghubungkan dengan spesialisasi
            $table->timestamps();


            $table->unique(['user_id', 'specialization_id']); // Membuat kombinasi unik untuk setiap hubungan dokter dan spesialisasi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokter_specilization');
    }
};