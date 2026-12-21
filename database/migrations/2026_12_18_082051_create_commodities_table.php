<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel commodities (data master komoditas & toleransi susut).
     */
    public function up(): void
    {
        Schema::create('commodities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('category'); // e.g. Sayuran Buah, Sayuran Daun, Umbi
            $table->string('unit')->default('kg');
            $table->decimal('shrinkage_tolerance_pct', 5, 2)->default(2.00); // Batas toleransi susut bobot default 2%
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('commodities');
    }
};
