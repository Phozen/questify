<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🔹 1. Run your custom seeders first
        $this->call([
            CategorySeeder::class,
            ItemSeeder::class,
            ShopItemSeeder::class,
        ]);

        // 🔹 2. (Optional) Create a test user for development
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'), // add a password so you can log in
        ]);
    }
}
