<?php

namespace App\Http\Controllers;

use App\Models\ShopItem;
use App\Models\Inventory;
use App\Models\Character;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Show shop page (Blade).
     */
    public function index()
    {
        $shopItems = ShopItem::with('item')->get();
        return view('questify.shop', compact('shopItems'));
    }

    /**
     * Purchase an item and add it to player's inventory.
     */
    public function purchase(Request $request, $id)
    {
        $shopItem = ShopItem::with('item')->findOrFail($id);
        $character = Character::where('user_id', Auth::id())->firstOrFail();

        // Validate quantity (default 1)
        $validated = $request->validate([
            'quantity' => 'nullable|integer|min:1|max:99',
        ]);
        $quantity = $validated['quantity'] ?? 1;

        // Total cost
        $totalCost = $shopItem->price * $quantity;

        // Check if user has enough coins
        if ($character->coins < $totalCost) {
            return redirect()
                ->back()
                ->with('error', "Not enough coins! You need {$totalCost}, but you have {$character->coins}.");
        }

        // Inventory limit (optional)
        $inventoryCap = 99;

        // Get inventory entry (or create)
        $inventory = Inventory::firstOrCreate(
            ['user_id' => Auth::id(), 'item_id' => $shopItem->item_id],
            ['quantity' => 0, 'is_equipped' => false]
        );

        // Prevent overflow
        if ($inventory->quantity + $quantity > $inventoryCap) {
            return redirect()
                ->back()
                ->with('error', "You can only hold up to {$inventoryCap} of this item.");
        }

        // Deduct coins
        $character->decrement('coins', $totalCost);

        // Increase inventory
        $inventory->increment('quantity', $quantity);

        // Redirect with success
        return redirect()
            ->back()
            ->with('success', "You purchased {$quantity} × {$shopItem->item->name}!");
    }
}
