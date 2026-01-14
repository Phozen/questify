@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">🏬 Shop Items</h1>

<a href="{{ route('admin.shop.create') }}"
   class="bg-indigo-600 text-white px-4 py-2 rounded mb-4 inline-block">
    ➕ Add Shop Item
</a>

@if(session('success'))
<div class="bg-green-100 text-green-800 p-3 rounded mb-4">
    {{ session('success') }}
</div>
@endif


{{-- ==========================
     DESKTOP / TABLE VIEW
   ========================== --}}
<div class="hidden sm:block">
    <table class="w-full bg-white shadow rounded">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3">ID</th>
                <th class="p-3">Item</th>
                <th class="p-3">Type</th>
                <th class="p-3">Price</th>
                <th class="p-3">Active?</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($shopItems as $s)
            <tr class="border-b">
                <td class="p-3">{{ $s->id }}</td>
                <td class="p-3">{{ $s->item->name }}</td>
                <td class="p-3">{{ ucfirst($s->item->type) }}</td>
                <td class="p-3">{{ $s->price }} coins</td>

                <td class="p-3">
                    @if($s->is_active)
                        <span class="text-green-600 font-bold">Active</span>
                    @else
                        <span class="text-red-600 font-bold">Inactive</span>
                    @endif
                </td>

                <td class="p-3 flex gap-3">
                    <a href="{{ route('admin.shop.edit', $s->id) }}"
                       class="text-blue-600 hover:underline">
                        Edit
                    </a>

                    <form action="{{ route('admin.shop.destroy', $s->id) }}"
                          method="POST"
                          onsubmit="return confirm('Delete this shop item?');">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>



{{-- ==========================
     MOBILE CARD VIEW
   ========================== --}}
<div class="sm:hidden space-y-4">
    @foreach($shopItems as $s)
    <div class="bg-white shadow rounded-lg p-4">

        {{-- Header + Status --}}
        <div class="flex justify-between items-center mb-3">

            <div>
                <p class="font-bold text-lg">{{ $s->item->name }}</p>
                <p class="text-sm text-gray-500">Type: {{ ucfirst($s->item->type) }}</p>
            </div>

            <div>
                @if($s->is_active)
                    <span class="px-3 py-1 text-xs bg-green-100 text-green-700 font-semibold rounded-full">
                        Active
                    </span>
                @else
                    <span class="px-3 py-1 text-xs bg-red-100 text-red-700 font-semibold rounded-full">
                        Inactive
                    </span>
                @endif
            </div>

        </div>

        {{-- Price --}}
        <div class="mb-3">
            <p class="text-gray-500 text-xs">PRICE</p>
            <p class="font-bold text-lg">💰 {{ $s->price }} coins</p>
        </div>

        {{-- Info Grid --}}
        <div class="grid grid-cols-2 gap-3 text-sm mb-4">

            <div class="bg-indigo-50 p-3 rounded shadow-sm text-center">
                <p class="text-gray-500 text-xs">ITEM ID</p>
                <p class="font-bold text-lg">{{ $s->id }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded shadow-sm text-center">
                <p class="text-gray-500 text-xs">TYPE</p>
                <p class="font-bold text-lg">{{ ucfirst($s->item->type) }}</p>
            </div>

        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-col gap-3">

            <a href="{{ route('admin.shop.edit', $s->id) }}"
               class="w-full text-center bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700">
                ✏️ Edit
            </a>

            <form action="{{ route('admin.shop.destroy', $s->id) }}"
                  method="POST"
                  onsubmit="return confirm('Delete this shop item?');"
                  class="w-full">
                @csrf
                @method('DELETE')
                <button class="w-full bg-red-600 text-white py-2 rounded-lg shadow hover:bg-red-700">
                    🗑️ Delete
                </button>
            </form>

        </div>

    </div>
    @endforeach
</div>

@endsection
