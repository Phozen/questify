<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'effect_value', 'effect_description', 'description', 'icon'];

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function shopItem()
    {
        return $this->hasOne(ShopItem::class);
    }
}
