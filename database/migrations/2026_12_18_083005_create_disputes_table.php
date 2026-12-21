<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel disputes (pusat resolusi sengketa/susut melebihi toleransi).
     */
    public function up(): void
    {
        Schema::create('disputes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $table->foreignUuid('complainant_id')->constrained('users')->cascadeOnDelete();
            $table->text('reason');
            $table->string('evidence_photo')->nullable();
            $table->text('resolution_notes')->nullable();
            $table->enum('status', ['OPEN', 'INVESTIGATING', 'RESOLVED', 'REJECTED'])->default('OPEN');
            $table->decimal('refunded_amount', 12, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};
