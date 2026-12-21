<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel driver_profiles untuk pengantar/kurir (armada, plat nomor, kapasitas, cold-chain).
     */
    public function up(): void
    {
        Schema::create('driver_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('vehicle_type'); // e.g. Pickup, Box Truck, Motor
            $table->string('vehicle_plate');
            $table->decimal('max_capacity_kg', 10, 2);
            $table->boolean('has_cold_chain')->default(false);
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_profiles');
    }
};
