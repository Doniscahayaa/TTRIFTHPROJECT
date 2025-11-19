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
        // Create a normal test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'role' => 'buyer',
        ]);

        // Create an admin user admin1 (email: admin1@example.com / password: password)
        User::factory()->create([
            'name' => 'admin1',
            'email' => 'admin1@example.com',
            'role' => 'admin',
        ]);
    }
}
