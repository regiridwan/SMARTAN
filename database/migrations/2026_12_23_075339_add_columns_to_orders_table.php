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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('store_name')->nullable()->after('buyer_id');
            $table->unsignedBigInteger('region_id')->nullable()->after('store_name');
            $table->text('delivery_address')->nullable()->after('region_id');
            $table->string('buyer_phone')->nullable()->after('delivery_address');
            $table->string('buyer_email')->nullable()->after('buyer_phone');
            $table->decimal('shipping_cost', 12, 2)->default(0)->after('escrow_amount');
            $table->string('shipping_courier')->nullable()->after('shipping_cost');
            $table->string('shipping_service')->nullable()->after('shipping_courier');
            $table->text('notes')->nullable()->change();

            $table->foreign('region_id')->references('id')->on('regions')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['region_id']);
            $table->dropColumn([
                'store_name',
                'region_id',
                'delivery_address',
                'buyer_phone',
                'buyer_email',
                'shipping_cost',
                'shipping_courier',
                'shipping_service',
            ]);
        });
    }
};
