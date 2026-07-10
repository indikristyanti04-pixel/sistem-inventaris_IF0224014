<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        if (!User::where('email', 'admin@inventaris.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@inventaris.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]);
        }

        // Petugas
        if (!User::where('email', 'petugas@inventaris.com')->exists()) {
            User::create([
                'name' => 'Petugas',
                'email' => 'petugas@inventaris.com',
                'password' => Hash::make('password'),
                'role' => 'petugas',
            ]);
        }

        // Pembeli
        if (!User::where('email', 'pembeli@inventaris.com')->exists()) {
            User::create([
                'name' => 'Pembeli',
                'email' => 'pembeli@inventaris.com',
                'password' => Hash::make('password'),
                'role' => 'pembeli',
            ]);
        }

        $this->command->info('Seeder berhasil dijalankan!');
    }
}