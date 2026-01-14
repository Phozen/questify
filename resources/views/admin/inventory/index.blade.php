@extends('admin.layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">🎒 Inventory Editor</h1>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-800 p-3 rounded">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-4 bg-red-100 text-red-800 p-3 rounded">
        {{ session('error') }}
    </div>
@endif



{{-- ==================================
     FILTERS (Responsive)
================================== --}}
<div class="mb-4 bg-white p-4 rounded shadow">

    <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

        {{-- USER --}}
        <div>
            <label class="block text-sm font-medium">User</label>
            <select name="user_id" class="border rounded p-2 w-full">
                <option value="">All Users</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected($filters['user_id']==$u->id)>
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ITEM --}}
        <div>
            <label class="block text-sm font-medium">Item</label>
            <select name="item_id" class="border rounded p-2 w-full">
                <option value="">All Items</option>
                @foreach($items as $it)
                    <option value="{{ $it->id }}" @selected($filters['item_id']==$it->id)>
                        {{ $it->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- TYPE --}}
        <div>
            <label class="block text-sm font-medium">Type</label>
            <select name="type" class="border rounded p-2 w-full">
                <option value="">Any</option>
                <option value="cosmetic" @selected($filters['type']=='cosmetic')>Cosmetic</option>
                <option value="hp_potion" @selected($filters['type']=='hp_potion')>HP Potion</option>
                <option value="exp_potion" @selected($filters['type']=='exp_potion')>XP Potion</option>
            </select>
        </div>

        {{-- BUTTONS --}}
        <div class="flex items-end justify-end gap-2">
            <a href="{{ route('admin.inventory.create') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded">
                + Add Item
            </a>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Apply Filters
            </button>
        </div>

    </form>
</div>




{{-- ==================================
     DESKTOP TABLE VIEW
================================== --}}
<div class="hidden sm:block bg-white shadow rounded-lg p-4">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b">
                <th class="p-2">User</th>
                <th class="p-2">Item</th>
                <th class="p-2">Type</th>
                <th class="p-2">Quantity</th>
                <th class="p-2">Equipped</th>
                <th class="p-2">Updated</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($inventory as $entry)
                <tr class="border-b">
                    <td class="p-2">{{ $entry->user->name }}</td>
                    <td class="p-2">{{ $entry->item->name }}</td>
                    <td class="p-2">{{ $entry->item->type }}</td>
                    <td class="p-2">{{ $entry->quantity }}</td>

                    <td class="p-2">
                        @if($entry->is_equipped)
                            <span class="text-green-600 font-semibold">Yes</span>
                        @else —
                        @endif
                    </td>

                    <td class="p-2">{{ $entry->updated_at->format('Y-m-d H:i') }}</td>

                    <td class="p-2 flex gap-3">
                        <a href="{{ route('admin.inventory.edit', $entry->id) }}" 
                           class="text-indigo-600 underline">Edit</a>

                        <form action="{{ route('admin.inventory.destroy', $entry->id) }}"
                              method="POST"
                              class="inline"
                              onsubmit="return confirm('Delete this inventory item?');">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-4 text-center text-gray-500">No inventory found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $inventory->links() }}
    </div>
</div>




{{-- ==================================
     MOBILE CARD VIEW
================================== --}}
<div class="sm:hidden space-y-4">

    @forelse($inventory as $entry)
    <div class="bg-white shadow rounded-lg p-4">

        {{-- Header --}}
        <div class="flex justify-between items-start mb-3">

            <div>
                <p class="font-bold text-lg">{{ $entry->item->name }}</p>
                <p class="text-gray-500 text-sm">Owned by: {{ $entry->user->name }}</p>
            </div>

            <p class="text-xs text-gray-400">
                {{ $entry->updated_at->format('M d, H:i') }}
            </p>

        </div>

        {{-- Type + Quantity --}}
        <div class="grid grid-cols-2 gap-4 mb-4 text-center">

            <div class="bg-indigo-50 p-3 rounded shadow-sm">
                <p class="text-gray-500 text-xs">TYPE</p>
                <p class="font-bold text-lg">{{ ucfirst($entry->item->type) }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded shadow-sm">
                <p class="text-gray-500 text-xs">QUANTITY</p>
                <p class="font-bold text-lg">{{ $entry->quantity }}</p>
            </div>

        </div>


        {{-- Buttons --}}
        <div class="flex flex-col gap-3">

            <a href="{{ route('admin.inventory.edit', $entry->id) }}"
               class="w-full text-center bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700">
                ✏️ Edit
            </a>

            <form action="{{ route('admin.inventory.destroy', $entry->id) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this inventory item?');">
                @csrf
                @method('DELETE')
                <button class="w-full bg-red-600 text-white py-2 rounded-lg shadow hover:bg-red-700">
                    🗑️ Delete
                </button>
            </form>

        </div>

    </div>
    @empty

    <p class="text-center text-gray-500">No inventory found.</p>

    @endforelse

    <div>
        {{ $inventory->links() }}
    </div>

</div>

@endsection
