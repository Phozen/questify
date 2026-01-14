<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\ShopItem;

class ShopItemSeeder extends Seeder
{
    public function run(): void
    {
        $smallPotion = Item::where('name', 'Small HP Potion')->first();
        $largePotion = Item::where('name', 'Large HP Potion')->first();
        $hat = Item::where('name', 'Basic Hat')->first();

        if ($smallPotion && $largePotion && $hat) {
            ShopItem::insert([
                [
                    'item_id' => $smallPotion->id,
                    'price' => 50,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'item_id' => $largePotion->id,
                    'price' => 120,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'item_id' => $hat->id,
                    'price' => 200,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
