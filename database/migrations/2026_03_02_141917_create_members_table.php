<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {

            // Nomor telepon sebagai PRIMARY KEY
            $table->string('id')->primary();

            $table->string('name');
            $table->string('email')->nullable();
            $table->text('address')->nullable();

            $table->integer('points')->default(0);
            $table->enum('level', ['regular', 'silver', 'gold'])
                  ->default('regular');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
