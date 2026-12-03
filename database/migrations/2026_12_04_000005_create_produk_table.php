<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk', 150);
            $table->string('merek');
            $table->integer('harga');
            $table->integer('berat_gram');
            $table->integer('panjang_cm');
            $table->integer('lebar_cm');
            $table->integer('tinggi_cm');
            $table->unsignedBigInteger('merek_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
