<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RewardLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'task_id',
        'exp_gained',
        'coins_gained',
        'item_dropped'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_dropped');
    }
}
