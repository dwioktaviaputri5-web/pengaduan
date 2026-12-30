<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('admin123'),
                'role' => 'admin',
            ]
        );

        // Akun Demo Warga
        User::updateOrCreate(
            ['email' => 'warga@example.com'],
            [
                'name' => 'Warga Masyarakat',
                'password' => bcrypt('password123'),
                'role' => 'warga',
            ]
        );
    }
}
