@extends('layouts.questify-redesign')

@section('content')

@php
    $equippedCosmetic = $inventory->first(function($slot) {
        return $slot->item->type === 'cosmetic' && $slot->is_equipped;
    });

    $tab = request('tab', 'all');

    $filteredInventory = $inventory->filter(function($slot) use ($tab) {
        if ($tab === 'all') return true;
        return $slot->item->type === $tab;
    });
@endphp

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">🎒 BAG</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

<!-- Tabs -->
<div class="flex justify-center gap-2 mb-6">

    <a href="{{ route('inventory.index', ['tab' => 'all']) }}"
        class="pixel-btn px-3 py-2 text-xs {{ $tab === 'all' ? 'bg-yellow-500' : 'bg-gray-600' }}">
        📦 All
    </a>

    <a href="{{ route('inventory.index', ['tab' => 'hp_potion']) }}"
        class="pixel-btn px-3 py-2 text-xs {{ $tab === 'hp_potion' ? 'bg-yellow-500' : 'bg-gray-600' }}">
        ❤️ HP Potions
    </a>

    <a href="{{ route('inventory.index', ['tab' => 'xp_potion']) }}"
        class="pixel-btn px-3 py-2 text-xs {{ $tab === 'xp_potion' ? 'bg-yellow-500' : 'bg-gray-600' }}">
        ⭐ XP Potions
    </a>

    <a href="{{ route('inventory.index', ['tab' => 'cosmetic']) }}"
        class="pixel-btn px-3 py-2 text-xs {{ $tab === 'cosmetic' ? 'bg-yellow-500' : 'bg-gray-600' }}">
        🎨 Cosmetics
    </a>

</div>

{{-- Flash Messages --}}
@if(session('success'))
    <div class="game-panel bg-green-100 border-green-600 p-4 mb-6 text-center max-w-md mx-auto">
        <span class="text-2xl">✅</span>
        <p class="text-green-800 text-sm text-smooth mt-2">{{ session('success') }}</p>
    </div>
@endif

@if(session('error'))
    <div class="game-panel bg-red-100 border-red-600 p-4 mb-6 text-center max-w-md mx-auto">
        <span class="text-2xl">❌</span>
        <p class="text-red-800 text-sm text-smooth mt-2">{{ session('error') }}</p>
    </div>
@endif

@if($filteredInventory->count() > 0)

    <!-- Inventory Counter -->
    <div class="game-panel p-4 mb-6 text-center max-w-md mx-auto">
        <span class="text-3xl">🎒</span>
        <span class="text-2xl font-bold text-gray-800 ml-3">{{ $filteredInventory->count() }}</span>
        <span class="text-sm text-gray-600 text-smooth ml-2">Items in Bag</span>
    </div>

    <!-- Inventory Grid -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        @foreach($filteredInventory as $slot)
        <div class="game-panel p-5 flex flex-col">

            <!-- Item Icon -->
            @if($slot->item->icon)
                <div class="text-center mb-3">
                    <div class="w-20 h-20 mx-auto bg-gradient-to-br from-gray-100 to-gray-200 pixel-border-sm flex items-center justify-center">
                        <span class="text-5xl">{{ $slot->item->icon }}</span>
                    </div>
                </div>
            @endif

            <!-- Item Name -->
            <h2 class="font-bold text-center text-gray-800 mb-1 text-smooth">
                {{ $slot->item->name }}
            </h2>

            <!-- Item Type Badge -->
            <div class="text-center mb-3">
                <span class="px-3 py-1 text-xs rounded pixel-border-sm
                    @if($slot->item->type === 'hp_potion') bg-red-100 text-red-700
                    @elseif($slot->item->type === 'xp_potion') bg-blue-100 text-blue-700
                    @elseif($slot->item->type === 'cosmetic') bg-purple-100 text-purple-700
                    @else bg-gray-100 text-gray-700
                    @endif text-smooth">
                    {{ ucfirst(str_replace('_', ' ', $slot->item->type)) }}
                </span>
            </div>

            <!-- Item Description -->
            @if($slot->item->description)
                <p class="text-xs text-gray-600 text-center mb-3 text-smooth px-2">
                    {{ $slot->item->description }}
                </p>
            @endif

            <!-- Item Effect -->
            @if($slot->item->type === 'hp_potion' || $slot->item->type === 'xp_potion')
                <div class="parchment pixel-border-sm p-2 mb-3 text-center">
                    <p class="text-sm font-bold
                        @if($slot->item->type === 'hp_potion') text-red-700
                        @else text-blue-700
                        @endif text-smooth">
                        @if($slot->item->type === 'hp_potion')
                            +{{ $slot->item->effect_value }} ❤️ HP
                        @else
                            +{{ $slot->item->effect_value }} ⭐ XP
                        @endif
                    </p>
                </div>
            @endif

            <!-- Quantity -->
            <div class="text-center mb-3">
                <span class="text-xs text-gray-600 text-smooth">Quantity:</span>
                <span class="text-lg font-bold text-gray-800">{{ $slot->quantity }}</span>
            </div>

            <!-- Equipped Status -->
            @if($slot->item->type === 'cosmetic' && $slot->is_equipped)
                <div class="parchment pixel-border-sm p-2 mb-3 text-center">
                    <p class="text-xs font-bold text-green-700 text-smooth">✅ EQUIPPED</p>
                </div>
            @endif

            <!-- Action Buttons -->
            <div class="mt-auto space-y-2">

                {{-- HP Potion --}}
                @if($slot->item->type === 'hp_potion')
                    @php
                        $maxHp = 100 + (auth()->user()->character->level - 1) * 10;
                        $isFull = auth()->user()->character->hp >= $maxHp;
                    @endphp

                    <form action="{{ route('inventory.use', $slot->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            @if($isFull) disabled @endif
                            class="pixel-btn w-full py-2 text-xs
                                @if($isFull)
                                    bg-gray-400 cursor-not-allowed text-white
                                @else
                                    bg-red-500 hover:bg-red-600 text-white
                                @endif">
                            @if($isFull)
                                ❤️ HP FULL
                            @else
                                🧪 USE POTION
                            @endif
                        </button>
                    </form>
                @endif

                {{-- XP Potion --}}
                @if($slot->item->type === 'xp_potion')
                    <form action="{{ route('inventory.use', $slot->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="pixel-btn bg-blue-500 hover:bg-blue-600 text-white w-full py-2 text-xs">
                            🧪 USE POTION
                        </button>
                    </form>
                @endif

                {{-- Cosmetics --}}
                @if($slot->item->type === 'cosmetic')
                    @php
                        $anotherEquipped = $equippedCosmetic && $equippedCosmetic->id !== $slot->id;
                    @endphp

                    @if($slot->is_equipped)
                        <form action="{{ route('inventory.equip', $slot->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="pixel-btn bg-purple-500 hover:bg-purple-600 text-white w-full py-2 text-xs">
                                👕 UNEQUIP
                            </button>
                        </form>
                    @elseif($anotherEquipped)
                        <button disabled
                            class="pixel-btn bg-gray-400 cursor-not-allowed text-white w-full py-2 text-xs">
                            🚫 ANOTHER EQUIPPED
                        </button>
                    @else
                        <form action="{{ route('inventory.equip', $slot->id) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="pixel-btn bg-purple-500 hover:bg-purple-600 text-white w-full py-2 text-xs">
                                👕 EQUIP
                            </button>
                        </form>
                    @endif
                @endif

            </div>

        </div>
        @endforeach

    </div>

@else

    <!-- Empty State For Tab -->
    <div class="game-panel p-12 text-center max-w-md mx-auto">
        <div class="text-6xl mb-4 opacity-50">🎒</div>
        <h2 class="text-xl text-yellow-600 mb-4">NO ITEMS HERE</h2>
        <p class="text-sm text-gray-700 text-smooth mb-6">
            Try switching tabs or visit the shop!
        </p>
        <a href="{{ route('shop.index') }}"
           class="pixel-btn bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 text-xs inline-block">
            🏪 VISIT SHOP
        </a>
    </div>

@endif

@endsection
