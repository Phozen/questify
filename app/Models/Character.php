<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'sprite',
        'level',
        'exp',
        'hp',
        'coins',
        'equipped_cosmetic_id',
    ];

    public function equippedCosmetic()
    {
        return $this->belongsTo(Item::class, 'equipped_cosmetic_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
