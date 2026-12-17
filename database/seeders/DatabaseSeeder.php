<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun admin untuk praktikum (password di-hash otomatis oleh model User).
        User::updateOrCreate(
            ['email' => 'admin@merch.test'],
            ['name' => 'Admin Merch', 'password' => 'password'],
        );

        $this->call(ProductSeeder::class);
    }
}
