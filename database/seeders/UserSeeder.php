<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Administrator',
                'username' => 'claudia_admin',
                'nama_lengkap' => 'Claudia Azzahra',
                'no_hp' => '081234567890',
                'kelas' => 'SI4907',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status_akun' => 'Aktif',
            ]
        );

        // Akun Staff
        User::updateOrCreate(
            ['email' => 'staff@gmail.com'],
            [
                'name' => 'Staff Modul',
                'username' => 'staff_nusacart',
                'nama_lengkap' => 'Staff Nusacart',
                'no_hp' => '081298765432',
                'kelas' => 'SI4907',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'status_akun' => 'Aktif',
            ]
        );
    }
}
