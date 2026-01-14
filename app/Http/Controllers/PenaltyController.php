<?php

namespace App\Http\Controllers;

use App\Models\PenaltyLog;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class PenaltyController extends Controller
{
    /**
     * Apply HP penalty to current user (e.g., failed task, missed daily, bad habit).
     */
    public function apply(Request $request)
    {
        $validated = $request->validate([
            'hp_lost' => 'required|integer|min:1|max:100',
            'task_id' => 'nullable|integer',
        ]);

        $character = Character::where('user_id', Auth::id())->firstOrFail();

        // Calculate new HP after penalty
        $newHp = max(0, $character->hp - $validated['hp_lost']);
        $character->update(['hp' => $newHp]);

        // Log the penalty
        PenaltyLog::create([
            'user_id' => Auth::id(),
            'task_id' => $validated['task_id'] ?? null,
            'hp_lost' => $validated['hp_lost'],
        ]);

        $message = "You lost {$validated['hp_lost']} HP.";

        // Handle reaching 0 HP — automatic level down
        if ($newHp <= 0) {
            if ($character->level > 1) {
                $character->decrement('level', 1);

                // Recalculate HP based on new level (base 100 + 10 per level)
                $maxHp = 100 + ($character->level - 1) * 10;
                $character->update(['hp' => $maxHp]);

                $message .= " 💀 HP reached 0! You lost a level. Now Level {$character->level} and HP restored to {$maxHp}.";
            } else {
                // Can't go below level 1
                $character->update(['hp' => 20]);
                $message .= " 💀 HP reached 0! You stayed at Level 1, but HP restored to 20.";
            }
        }

        return response()->json([
            'message' => $message,
            'current_hp' => $character->hp,
            'current_level' => $character->level,
            'hp_lost' => $validated['hp_lost'],
        ]);
    }
}
