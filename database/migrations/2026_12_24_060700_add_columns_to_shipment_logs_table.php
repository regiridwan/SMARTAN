<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk memastikan tabel shipment_logs memiliki kolom status, status_from, status_to, dan actor_id.
     */
    public function up(): void
    {
        Schema::table('shipment_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('shipment_logs', 'status')) {
                $table->string('status', 50)->default('REQUESTED_PNICKUP');
            } else {
                $table->string('status', 50)->default('REQUESTED_PICKUP')->change();
            }

            if (!Schema::hasColumn('shipment_logs', 'status_from')) {
                $table->string('status_from', 50)->nullable();
            }
            if (!Schema::hasColumn('shipment_logs', 'status_to')) {
                $table->string('status_to', 50)->nullable();
            }
            if (!Schema::hasColumn('shipment_logs', 'actor_id')) {
                $table->uuid('actor_id')->nullable();
            }
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('shipment_logs', function (Blueprint $table) {
            $table->dropColumn(['status_from', 'status_to', 'actor_id']);
        });
    }
};
