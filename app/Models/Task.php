<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'difficulty',
        'due_date',
        'status',
        'proof_file',
        'review_status',
        'reviewed_by',
        'review_notes',
        'reviewed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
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
