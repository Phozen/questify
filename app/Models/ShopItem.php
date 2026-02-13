<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'price',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
