<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopItem;
use App\Models\Item;
use Illuminate\Http\Request;

class ShopItemController extends Controller
{
    /**
     * List shop items.
     */
    public function index()
    {
        $shopItems = ShopItem::with('item')->orderBy('id')->get();
        return view('admin.shop.index', compact('shopItems'));
    }

    /**
     * Create new shop item.
     */
    public function create()
    {
        $items = Item::all();
        return view('admin.shop.create', compact('items'));
    }

    /**
     * Store shop item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'price'   => 'required|integer|min:1',
        ]);

        ShopItem::create([
            'item_id' => $validated['item_id'],
            'price'   => $validated['price'],
            'is_active' => true,
        ]);

        return redirect()->route('admin.shop.index')
            ->with('success', 'Shop item added.');
    }

    /**
     * Edit shop item.
     */
    public function edit($id)
    {
        $shopItem = ShopItem::findOrFail($id);
        $items = Item::all(); // Allow change of item if wanted

        return view('admin.shop.edit', compact('shopItem', 'items'));
    }

    /**
     * Update shop item.
     */
    public function update(Request $request, $id)
    {
        $shopItem = ShopItem::findOrFail($id);

        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'price' => 'required|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        //$validated['is_active'] = $request->has('is_active');

        $shopItem->update($validated);

        return redirect()->route('admin.shop.index')
            ->with('success', 'Shop item updated.');
    }

    /**
     * Delete shop item.
     */
    public function destroy($id)
    {
        ShopItem::findOrFail($id)->delete();

        return redirect()->route('admin.shop.index')
            ->with('success', 'Shop item removed.');
    }
}
