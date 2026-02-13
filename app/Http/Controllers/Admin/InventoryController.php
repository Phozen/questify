<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Item;
use App\Models\User;
use App\Models\Character;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    /**
     * Show all inventory entries with filters.
     */
    public function index(Request $request)
    {
        $userId = $request->query('user_id');
        $itemId = $request->query('item_id');
        $type   = $request->query('type');

        $query = Inventory::with(['user', 'item']);

        if ($userId) {
            $query->where('user_id', $userId);
        }
        if ($itemId) {
            $query->where('item_id', $itemId);
        }
        if ($type) {
            $query->whereHas('item', fn ($q) => $q->where('type', $type));
        }

        $inventory = $query->orderBy('user_id')->paginate(20)->withQueryString();

        return view('admin.inventory.index', [
            'inventory' => $inventory,
            'users' => User::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
            'filters' => [
                'user_id' => $userId,
                'item_id' => $itemId,
                'type' => $type,
            ]
        ]);
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.inventory.create', [
            'users' => User::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    /**
     * Add item to a user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $existing = Inventory::where('user_id', $validated['user_id'])
            ->where('item_id', $validated['item_id'])
            ->first();

        if ($existing) {
            $existing->increment('quantity', $validated['quantity']);
        } else {
            Inventory::create([
                'user_id' => $validated['user_id'],
                'item_id' => $validated['item_id'],
                'quantity' => $validated['quantity'],
                'is_equipped' => false,
            ]);
        }

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Item added to user inventory.');
    }

    /**
     * Edit inventory entry.
     */
    public function edit(Inventory $inventory)
    {
        return view('admin.inventory.edit', [
            'entry' => $inventory,
            'users' => User::orderBy('name')->get(),
            'items' => Item::orderBy('name')->get(),
        ]);
    }

    /**
     * Update inventory entry.
     */
    public function update(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:0',
            'is_equipped' => 'boolean'
        ]);

        // Handle cosmetic equip logic
        if (isset($validated['is_equipped']) && $validated['is_equipped']) {
            if ($inventory->item->type !== 'cosmetic') {
                return back()->with('error', 'Only cosmetics can be equipped.');
            }

            // Unequip all other cosmetics from this user
            Inventory::where('user_id', $inventory->user_id)
                ->where('id', '!=', $inventory->id)
                ->update(['is_equipped' => false]);

            // Update character equipped cosmetic
            Character::where('user_id', $inventory->user_id)
                ->update(['equipped_cosmetic' => $inventory->item->name]);
        }

        $inventory->update($validated);

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory updated.');
    }

    /**
     * Remove an item from inventory.
     */
    public function destroy(Inventory $inventory)
    {
        // If deleting equipped cosmetic, unequip from character
        if ($inventory->is_equipped && $inventory->item->type === 'cosmetic') {
            Character::where('user_id', $inventory->user_id)
                ->update(['equipped_cosmetic' => null]);
        }

        $inventory->delete();

        return redirect()->route('admin.inventory.index')
            ->with('success', 'Inventory item removed.');
    }
}
