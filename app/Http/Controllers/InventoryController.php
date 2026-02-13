<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Item;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Display all inventory items for logged-in user.
     */
    public function index()
    {
        $inventory = Inventory::with('item')
            ->where('user_id', Auth::id())
            ->get();

        return view('questify.inventory', compact('inventory'));
    }

    /**
     * Use an item (e.g., HP potion, XP potion).
     */
    public function useItem($id)
    {
        $inventory = Inventory::with('item')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $character = Character::where('user_id', Auth::id())->firstOrFail();

        if ($inventory->quantity <= 0) {
            return redirect()->route('inventory.index')->with('error', 'No more items left!');
        }

        $item = $inventory->item;

        switch ($item->type) {

            case 'hp_potion':
                $healAmount = (int) $item->effect_value;
                $maxHp = 100 + ($character->level - 1) * 10;

                // Prevent wasting potion at full HP
                if ($character->hp >= $maxHp) {
                    return redirect()
                        ->route('inventory.index')
                        ->with('error', 'Your HP is already full!');
                }

                $newHp = min($maxHp, $character->hp + $healAmount);
                $healed = $newHp - $character->hp;

                $character->update(['hp' => $newHp]);
                $inventory->decrement('quantity');

                if ($inventory->quantity <= 0) {
                    $inventory->delete();
                }

                return redirect()
                    ->route('inventory.index')
                    ->with('success', "Used {$item->name}! Restored {$healed} HP.");


            case 'xp_potion':
                $xpAmount = (int) $item->effect_value;

                $inventory->decrement('quantity');
                $character->increment('exp', $xpAmount);

                // Check level up
                $characterController = app(CharacterController::class);
                $levelUpResult = $characterController->checkLevelUp($character);

                if ($inventory->quantity <= 0) {
                    $inventory->delete();
                }

                $msg = "Used {$item->name} and gained {$xpAmount} XP!";
                if ($levelUpResult['leveled_up']) {
                    $msg .= " " . $levelUpResult['message'];
                }

                return redirect()
                    ->route('inventory.index')
                    ->with('success', $msg);

            case 'cosmetic':
                return redirect()
                    ->route('inventory.index')
                    ->with('error', 'Use "Equip" to wear cosmetics.');
        }

        return redirect()
            ->route('inventory.index')
            ->with('error', 'This item cannot be used.');
    }

    /**
     * Equip or unequip a cosmetic item.
     */
    public function toggleEquip(int $id)
    {
        $inventory = Inventory::with('item')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $character = Character::where('user_id', Auth::id())->firstOrFail();

        if ($inventory->item->type !== 'cosmetic') {
            return redirect()->route('inventory.index')->with('error', 'This item cannot be equipped.');
        }

        // If equipping
        if (!$inventory->is_equipped) {

            // Check if another cosmetic is already equipped
            $alreadyEquipped = Inventory::where('user_id', Auth::id())
                ->where('is_equipped', true)
                ->whereHas('item', function ($q) {
                    $q->where('type', 'cosmetic');
                })
                ->first();

            if ($alreadyEquipped && $alreadyEquipped->id !== $inventory->id) {
                return redirect()
                    ->route('inventory.index')
                    ->with('error', 'You already have a cosmetic equipped!');
            }

            // Equip this one
            $inventory->update(['is_equipped' => true]);
            $character->update(['equipped_cosmetic_id' => $inventory->item->id]);

            return redirect()
                ->route('inventory.index')
                ->with('success', "{$inventory->item->name} equipped!");
        }

        // If unequipping
        $inventory->update(['is_equipped' => false]);
        $character->update(['equipped_cosmetic_id' => null]);

        return redirect()
            ->route('inventory.index')
            ->with('success', "{$inventory->item->name} unequipped.");


        return redirect()
            ->route('inventory.index')
            ->with(
                'success',
                $isEquipped
                ? "{$inventory->item->name} equipped!"
                : "{$inventory->item->name} unequipped."
            );
    }
}
