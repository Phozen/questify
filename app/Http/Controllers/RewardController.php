<?php

namespace App\Http\Controllers;

use App\Models\RewardLog;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    /**
     * Grant random item drop after completing a task.
     * Drop rates and rewards scale with character level.
     */
    public function randomDrop()
    {
        $character = Character::where('user_id', Auth::id())->firstOrFail();

        // Drop chance scales with level (higher level = slightly better odds)
        $baseChance = 30; // Base 30%
        $bonusChance = min(floor($character->level / 5) * 5, 20); // +5% per 5 levels, cap +20%
        $dropChance = rand(1, 100);

        if ($dropChance <= ($baseChance + $bonusChance)) {
            $item = Item::inRandomOrder()->first();

            // Add item to inventory
            $inventory = Inventory::firstOrCreate(
                ['user_id' => Auth::id(), 'item_id' => $item->id],
                ['quantity' => 0]
            );
            $inventory->increment('quantity', 1);

            // Optional: bonus coins for potion-type drops
            $bonusCoins = $item->type === 'hp_potion' ? 5 : 0;
            if ($bonusCoins > 0) {
                $character->increment('coins', $bonusCoins);
            }

            // Log reward
            RewardLog::create([
                'user_id' => Auth::id(),
                'task_id' => null,
                'exp_gained' => 0,
                'coins_gained' => $bonusCoins,
                'item_dropped' => $item->id,
            ]);

            return response()->json([
                'message' => "🎁 You found a {$item->name}!",
                'item' => $item,
                'bonus_coins' => $bonusCoins,
                'inventory_total' => $inventory->quantity,
            ]);
        }

        return response()->json(['message' => 'No item dropped this time.']);
    }

    /**
     * Grant XP manually or as a reward (for testing or events).
     */
    public function grantXp(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|integer|min:1|max:500',
        ]);

        $character = Character::where('user_id', Auth::id())->firstOrFail();
        $character->increment('exp', $validated['amount']);
        $character->refresh();

        // Run level-up check
        $characterController = app(CharacterController::class);
        $levelUpResult = $characterController->checkLevelUp($character);

        RewardLog::create([
            'user_id' => Auth::id(),
            'task_id' => null,
            'exp_gained' => $validated['amount'],
            'coins_gained' => 0,
            'item_dropped' => null,
        ]);

        $msg = "You gained {$validated['amount']} XP!";
        if ($levelUpResult['leveled_up']) {
            $msg .= " " . $levelUpResult['message'];
        }

        return response()->json([
            'message' => $msg,
            'current_level' => $character->level,
            'current_exp' => $character->exp,
            'current_hp' => $character->hp,
            'current_coins' => $character->coins,
        ]);
    }

}
