<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk mengubah tipe kolom status pada tabel orders menjadi string(50)
     * agar dapat menampung seluruh status alur transaksi end-to-end tanpa data truncation.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 50)->default('PENDING')->change();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['PENDING', 'CONFIRMED', 'PROCESSING', 'COMPLETED', 'CANCELLED'])->default('PENDING')->change();
        });
    }
};

