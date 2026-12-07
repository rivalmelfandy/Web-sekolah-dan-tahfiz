<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel periodes untuk manajemen periode/semester aktif.
     * Hanya satu periode yang boleh is_active = true dalam satu waktu —
     * constraint ini dijaga di level aplikasi (PeriodeController@activate).
     */
    public function up(): void
    {
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran', 9);     // contoh: "2026/2027"
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            // Index untuk mempercepat pencarian periode aktif
            $table->index('is_active');
            // Satu kombinasi tahun + semester cukup ada sekali
            $table->unique(['tahun_ajaran', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodes');
    }
};
