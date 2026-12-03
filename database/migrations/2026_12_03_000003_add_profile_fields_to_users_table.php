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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->nullable()->after('name');
            $table->string('nama_lengkap')->nullable()->after('username');
            $table->string('no_hp')->nullable()->after('nama_lengkap');
            $table->string('kelas')->nullable()->after('no_hp');
            $table->string('status_akun')->default('Aktif')->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'nama_lengkap', 'no_hp', 'kelas', 'status_akun']);
        });
    }
};
