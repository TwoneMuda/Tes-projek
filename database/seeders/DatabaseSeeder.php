<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat Akun ADMIN
        User::create([
            'name' => 'Admin Nesa',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Password: password
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // 2. Buat Akun REDAKTUR
        User::create([
            'name' => 'Redaktur Berita',
            'email' => 'redaktur@example.com',
            'password' => Hash::make('password'),
            'role' => 'redaktur',
            'email_verified_at' => now(),
        ]);

        // 3. Buat Akun AUTHOR (Penulis)
        User::create([
            'name' => 'Penulis Handal',
            'email' => 'author@example.com',
            'password' => Hash::make('password'),
            'role' => 'author',
            'email_verified_at' => now(),
        ]);

        // 4. Buat Akun READER (Pembaca)
        User::create([
            'name' => 'Pembaca Setia',
            'email' => 'reader@example.com',
            'password' => Hash::make('password'),
            'role' => 'reader',
            'email_verified_at' => now(),
        ]);

        // Panggil seeder kategori berita (jika ada)
        $this->call([
            NewsCategorySeeder::class,
        ]);
    }
}