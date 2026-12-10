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
         Schema::create('customer', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('google_id')->nullable();
            $table->string('google_token')->nullable();
            $table->string('alamat')->nullable();
            $table->string('pos')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('user')->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::create('user', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('email')->unique();
            $table->enum('role', [0, 1, 2])->default(0); //  0 = Admin, 1 = SuperAdmin, 2=customer
            $table->boolean('status'); //  0 = Belum aktif, 1=Aktif
            $table->string('password');
            $table->string('hp', 13)->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });

    }
};
