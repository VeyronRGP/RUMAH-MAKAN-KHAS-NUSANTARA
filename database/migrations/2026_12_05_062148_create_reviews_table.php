<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('customer')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating'); // 1 sampai 5 bintang
            $table->text('komentar');
            $table->timestamps();

            // Satu pelanggan punya satu review per produk.
            $table->unique(['produk_id', 'customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};