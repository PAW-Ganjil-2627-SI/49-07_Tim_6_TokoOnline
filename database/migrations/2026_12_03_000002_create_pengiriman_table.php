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
        Schema::create('pengiriman', function (Blueprint $table) {
            $table->id();
            $table->string('kurir');
            $table->enum('layanan', ['reguler', 'express']);
            $table->enum('zona', ['jabodetabek', 'jawa-barat', 'jawa-tengah', 'jawa-timur', 'nasional']);
            $table->enum('status', ['aktif', 'nonaktif']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengiriman');
    }
};
