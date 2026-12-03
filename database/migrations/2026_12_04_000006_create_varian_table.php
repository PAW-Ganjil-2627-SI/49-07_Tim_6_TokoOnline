<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('varian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id');
            $table->string('warna', 50);
            $table->string('ukuran', 20);
            $table->integer('stok');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('varian');
    }
};
