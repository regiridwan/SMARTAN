<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('accommodations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name'); // Contoh: "Pickup L300 Bandung"
            $table->string('vehicle_type'); // Contoh: "Pickup", "Truk Engkel", "Box Pendingin"
            $table->string('plate_number')->unique(); // Contoh: "D 1234 ABC"
            $table->decimal('capacity_kg', 10, 2);
            $table->enum('condition_status', ['pending', 'verified', 'maintenance'])->default('pending');
            $table->text('condition_notes')->nullable();
            $table->uuid('verified_by')->nullable();
            $table->foreign('verified_by')->references('id')->on('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accommodations');
    }
};
