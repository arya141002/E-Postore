<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Relasi ke kategori
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            // Identitas produk
            $table->string('sku')->unique();
            $table->string('barcode')->nullable();
            $table->string('name');
            $table->string('slug')->unique()->nullable();
            $table->text('description')->nullable();

            // Harga tunggal
            $table->decimal('price', 15, 2);

            // Stok
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(0);

            // Status
            $table->enum('status', ['active', 'inactive'])->default('active');

            $table->timestamps();
            $table->softDeletes();

            // Index tambahan
            $table->index('category_id');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
