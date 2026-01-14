<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::insert([
            [
                'name' => 'Small HP Potion',
                'type' => 'hp_potion',
                'effect' => '+20 HP',
                'description' => 'Restores a small amount of HP.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Large HP Potion',
                'type' => 'hp_potion',
                'effect' => '+50 HP',
                'description' => 'Restores a large amount of HP.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Basic Hat',
                'type' => 'cosmetic',
                'effect' => 'Change appearance',
                'description' => 'A simple cosmetic hat for your character.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
