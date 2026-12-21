<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel stock_price_tiers (harga grosir berjenjang/tiering per kg).
     */
    public function up(): void
    {
        Schema::create('stock_price_tiers', function (Blueprint $table) {
            $table->id();
            $table->uuid('harvest_stock_id');
            $table->foreign('harvest_stock_id')->references('id')->on('harvest_stocks')->cascadeOnDelete();
            $table->decimal('min_qty_kg', 10, 2)->default(1.00);
            $table->decimal('price_per_kg', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_price_tiers');
    }
};
