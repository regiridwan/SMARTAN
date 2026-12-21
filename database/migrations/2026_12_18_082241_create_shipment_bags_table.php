<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel shipment_bags (bagging karung/krat & perhitungan susut/shrinkage).
     */
    public function up(): void
    {
        Schema::create('shipment_bags', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('shipment_id');
            $table->foreign('shipment_id')->references('id')->on('shipments')->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->string('qr_code_token')->unique();
            $table->decimal('weight_pickup_kg', 10, 2);
            $table->decimal('weight_buyer_kg', 10, 2)->nullable();
            $table->decimal('shrinkage_kg', 10, 2)->default(0.00);
            $table->enum('status', ['packed', 'scanned_pickup', 'scanned_buyer', 'rejected'])->default('packed');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipment_bags');
    }
};
