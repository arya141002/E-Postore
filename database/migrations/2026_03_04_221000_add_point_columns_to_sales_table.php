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
        Schema::table('sales', function (Blueprint $table) {
            $table->integer('manual_discount')->default(0)->after('total_amount');
            $table->integer('points_redeemed')->default(0)->after('manual_discount');
            $table->integer('point_discount_amount')->default(0)->after('points_redeemed');
            $table->integer('points_earned')->default(0)->after('point_discount_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn([
                'manual_discount',
                'points_redeemed',
                'point_discount_amount',
                'points_earned',
            ]);
        });
    }
};
