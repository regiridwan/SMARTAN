<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel harvest_stocks (stok panen petani dengan UUID).
     */
    public function up(): void
    {
        Schema::create('harvest_stocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('farmer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('commodity_id')->constrained('commodities')->cascadeOnDelete();
            $table->enum('grade', ['A', 'B', 'C'])->default('A');
            $table->decimal('total_qty_kg', 10, 2);
            $table->decimal('available_qty_kg', 10, 2);
            $table->date('harvest_date');
            $table->enum('status', ['available', 'reserved', 'sold', 'expired'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('harvest_stocks');
    }
};
