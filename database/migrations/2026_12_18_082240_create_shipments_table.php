<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel shipments (pengiriman logistik oleh kurir/pengantar).
     */
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignUuid('driver_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', [
                'ASSIGNED', 'ON_THE_WAY_PICKUP', 'LOADED', 
                'IN_TRANSIT', 'ARRIVED', 'COMPLETED', 'FAILED'
            ])->default('ASSIGNED');
            $table->decimal('pickup_lat', 10, 8)->nullable();
            $table->decimal('pickup_lng', 11, 8)->nullable();
            $table->decimal('delivery_lat', 10, 8)->nullable();
            $table->decimal('delivery_lng', 11, 8)->nullable();
            $table->string('pod_photo')->nullable(); // Proof of Delivery photo
            $table->text('pod_signature')->nullable(); // Digital signature
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
