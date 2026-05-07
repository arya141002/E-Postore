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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number')->unique();
            $table->dateTime('sale_date');

            // Kasir (WAJIB) - Asumsi user_id menggunakan BigInt standar Laravel
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Member (OPSIONAL)
            // 1. Buat kolomnya dulu sebagai string (karena id di members adalah varchar)
            $table->string('member_id')->nullable(); 

            // 2. Baru definisikan Foreign Key-nya
            $table->foreign('member_id')
                ->references('id')
                ->on('members')
                ->onDelete('set null');

            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('change_amount', 15, 2)->default(0);

            $table->enum('payment_method', ['cash', 'transfer', 'qris'])
                ->default('cash');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
