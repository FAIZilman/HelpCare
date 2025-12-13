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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('patient_id')->constrained('users', 'id')->onDelete('cascade'); // Menghubungkan ke tabel user (pasien)
            // $table->foreignId('request_obat_id')->constrained('request_resep_obats', 'id')->onDelete('cascade'); // Menghubungkan ke tabel user (pasien)
            $table->integer('nomor_antrian');
            $table->foreignId('doctor_id')->constrained('users', 'id')->onDelete('cascade'); // Menghubungkan ke tabel user (dokter)
            $table->string('medicine_name'); // Nama obat yang diresepkan
            $table->text('instructions'); // Instruksi penggunaan obat (dosis, cara pakai, dll)
            $table->integer('quantity'); // Jumlah obat yang diresepkan
            $table->string('dosis'); // Dosis obat yang diberikan
            $table->date('expiration_date'); // Tanggal kadaluarsa resep
            $table->enum('status', ['pending', 'processed', 'cancelled'])->default('pending'); // Status resep
            $table->date('tanggal')->default(now());
            $table->boolean('is_read')->nullable(true)->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};