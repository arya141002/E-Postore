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
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->string('label'); // Nama menu (misal: Dashboard)
            $table->string('route_name'); // Nama route (misal: admin.dashboard)
            $table->string('icon')->nullable(); // Class icon (misal: fa-home)
            $table->integer('order')->default(0); // Urutan tampil
            $table->string('permission')->nullable(); // Jika ingin filter berdasarkan role
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
