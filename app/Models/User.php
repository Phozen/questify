<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'is_admin'];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    protected $hidden = ['password', 'remember_token'];

    // Relationships
    public function character()
    {
        return $this->hasOne(Character::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function rewardLogs()
    {
        return $this->hasMany(RewardLog::class);
    }

    public function penaltyLogs()
    {
        return $this->hasMany(PenaltyLog::class);
    }
}
