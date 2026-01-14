<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    /**
     * Display a list of all items.
     */
    public function index()
    {
        $items = Item::orderBy('id')->get();
        return view('admin.items.index', compact('items'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin.items.create');
    }

    /**
     * Store new item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:hp_potion,xp_potion,cosmetic',
            'icon'  => 'nullable|string|max:10',
            'effect_value' => 'nullable|integer|min:1|max:999',
            'effect_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        // Override based on type
        if ($validated['type'] === 'cosmetic') {
            $validated['effect_value'] = null;
            $validated['effect_description'] = 'Changes appearance';
        }

        Item::create($validated);

        return redirect()->route('admin.items.index')
            ->with('success', 'Item created successfully.');
    }


    /**
     * Show edit form.
     */
    public function edit(Item $item)
    {
        return view('admin.items.edit', compact('item'));
    }

    /**
     * Update item.
     */
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'type'  => 'required|in:hp_potion,xp_potion,cosmetic',
            'icon'  => 'nullable|string|max:10',
            'effect_value' => 'nullable|integer|min:1|max:999',
            'effect_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validated['type'] === 'cosmetic') {
            $validated['effect_value'] = null;
            $validated['effect_description'] = 'Changes appearance';
        }

        $item->update($validated);

        return redirect()->route('admin.items.index')
            ->with('success', 'Item updated successfully.');
    }


    /**
     * Delete item.
     */
    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Item deleted.');
    }
}
