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
        Schema::table('shipments', function (Blueprint $table) {
            $table->string('status', 50)->default('REQUESTED_PICKUP')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->enum('status', [
                'ASSIGNED', 'ON_THE_WAY_PICKUP', 'LOADED', 
                'IN_TRANSIT', 'ARRIVED', 'COMPLETED', 'FAILED'
            ])->default('ASSIGNED')->change();
        });
    }
};
