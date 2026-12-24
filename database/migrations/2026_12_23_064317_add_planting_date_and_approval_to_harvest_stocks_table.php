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
        Schema::table('harvest_stocks', function (Blueprint $table) {
            $table->date('planting_date')->nullable()->after('harvest_date');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending')->after('status');
            $table->text('admin_notes')->nullable()->after('approval_status');
            $table->char('approved_by', 36)->nullable()->after('admin_notes');
            $table->timestamp('approved_at')->nullable()->after('approved_by');

            $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('harvest_stocks', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['planting_date', 'approval_status', 'admin_notes', 'approved_by', 'approved_at']);
        });
    }
};

