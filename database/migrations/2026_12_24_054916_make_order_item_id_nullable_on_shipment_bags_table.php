<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat order_item_id & qr_code_token / qr_code pada shipment_bags menjadi nullable.
     */
    public function up(): void
    {
        Schema::table('shipment_bags', function (Blueprint $table) {
            if (Schema::hasColumn('shipment_bags', 'order_item_id')) {
                $table->unsignedBigInteger('order_item_id')->nullable()->change();
            } else {
                $table->foreignId('order_item_id')->nullable()->constrained('order_items')->cascadeOnDelete();
            }

            if (Schema::hasColumn('shipment_bags', 'qr_code_token')) {
                $table->string('qr_code_token')->nullable()->change();
            }
            if (Schema::hasColumn('shipment_bags', 'qr_code')) {
                $table->string('qr_code')->nullable()->change();
            }
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::table('shipment_bags', function (Blueprint $table) {
            $table->unsignedBigInteger('order_item_id')->nullable(false)->change();
        });
    }
};

