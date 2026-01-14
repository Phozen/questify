<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            ['name' => 'Habit', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Daily', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'To-Do', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
