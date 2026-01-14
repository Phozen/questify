@extends('admin.layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">✏️ Edit Inventory</h1>

@if(session('error'))
    <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">{{ session('error') }}</div>
@endif

<div class="bg-white p-6 rounded shadow max-w-lg">
    <form method="POST" action="{{ route('admin.inventory.update', $entry->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium">User</label>
            <input type="text" value="{{ $entry->user->name }} ({{ $entry->user->email }})" disabled class="border rounded p-2 w-full bg-gray-50">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Item</label>
            <input type="text" value="{{ $entry->item->name }} — {{ $entry->item->type }}" disabled class="border rounded p-2 w-full bg-gray-50">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Quantity</label>
            <input type="number" name="quantity" min="0" value="{{ old('quantity', $entry->quantity) }}" class="border rounded p-2 w-full" required>
            <p class="text-xs text-gray-500 mt-1">Set to 0 to keep a record but mark as out of stock, or delete if you want to remove.</p>
        </div>

        <div class="mb-4">
            <label class="inline-flex items-center">
                @if($entry->item->type === 'cosmetic')
                    <input type="checkbox" name="is_equipped" value="1" class="form-checkbox" {{ $entry->is_equipped ? 'checked' : '' }}>
                    <span class="ml-2">Equipped</span>
                @else
                    <input type="checkbox" disabled class="form-checkbox">
                    <span class="ml-2 text-gray-500">Equip (only available for cosmetics)</span>
                @endif
            </label>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.inventory.index') }}" class="bg-gray-300 px-4 py-2 rounded">Back</a>
            <button class="bg-indigo-600 text-white px-4 py-2 rounded">Save</button>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.inventory.destroy', $entry->id) }}" class="mt-4" onsubmit="return confirm('Delete this inventory item?');">
        @csrf
        @method('DELETE')
        <button class="text-red-600 underline">Delete this inventory entry</button>
    </form>
</div>
@endsection
