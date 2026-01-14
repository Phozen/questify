<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;

class CharacterController extends Controller
{
    /**
     * Show character or prompt creation.
     */
    public function index()
    {
        $character = Character::where('user_id', Auth::id())
            ->with('equippedCosmetic')
            ->first();

        return view('questify.character', compact('character'));
    }

    /**
     * Create a new character.
     */
    public function store(Request $request)
    {
        $existing = Character::where('user_id', Auth::id())->first();
        if ($existing) {
            return redirect()->route('character.show')->with('error', 'You already have a character!');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:50',
            'sprite' => 'required|string|max:10',
        ]);

        Character::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'sprite' => $validated['sprite'],
            'level' => 1,
            'exp' => 0,
            'hp' => 100,
            'coins' => 0,
        ]);

        return redirect()->route('character.show')->with('success', 'Character created successfully!');
    }


    /**
     * Heal character HP (manual heal via potion or similar).
     */
    public function heal(Request $request)
    {
        $character = Character::where('user_id', Auth::id())->firstOrFail();

        $validated = $request->validate([
            'amount' => 'required|integer|min:1|max:100',
        ]);

        $maxHp = 100 + ($character->level - 1) * 10;
        $newHp = min($maxHp, $character->hp + $validated['amount']);
        $character->update(['hp' => $newHp]);

        return redirect()->back()->with('success', "Character healed by {$validated['amount']} HP!");
    }

    /**
     * Rest to passively recover HP.
     */
    public function rest()
    {
        $character = Character::where('user_id', Auth::id())->firstOrFail();

        $maxHp = 100 + ($character->level - 1) * 10;
        $healAmount = min(10, $maxHp - $character->hp);

        if ($healAmount <= 0) {
            return redirect()->back()->with('error', 'Already at full HP.');
        }

        $character->increment('hp', $healAmount);

        return redirect()->back()->with('success', "You rested and recovered {$healAmount} HP!");
    }

    /**
     * Level-up logic (called internally after XP gain)
     */
    public function checkLevelUp($character)
    {
        $leveledUp = false;
        $levelsGained = 0;

        // Keep leveling up as long as exp exceeds required threshold
        while ($character->exp >= $character->level * 100) {
            $character->exp -= $character->level * 100;
            $character->level += 1;
            $levelsGained++;
            $leveledUp = true;

            // Restore HP and give bonus coins
            $character->hp = min(100 + ($character->level - 1) * 10, 200);
            $character->coins += 50;
        }

        if ($leveledUp) {
            $character->save();

            return [
                'leveled_up' => true,
                'levels_gained' => $levelsGained,
                'message' => "🎉 Level Up! You gained {$levelsGained} level" . ($levelsGained > 1 ? 's' : '') .
                            ". You are now level {$character->level}! HP restored and coins awarded.",
            ];
        }

        return ['leveled_up' => false];
    }

}
