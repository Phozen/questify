@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">🏪 ITEM SHOP</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

<div class="flex justify-center mb-6">
    <div class="pixel-border-sm bg-yellow-50 px-4 py-3 flex items-center gap-2">
        <span class="text-xs text-gray-700 text-smooth">Your Coins:</span>
        <span class="text-2xl font-bold text-yellow-700">{{ auth()->user()->character->coins }}</span>
        <span class="text-3xl">💰</span>
    </div>
</div>

@if($shopItems->count() > 0)

@if(session('error'))
    <div class="pixel-border-sm bg-red-100 text-red-700 p-3 mb-4 text-center text-xs text-smooth">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="pixel-border-sm bg-green-100 text-green-700 p-3 mb-4 text-center text-xs text-smooth">
        {{ session('success') }}
    </div>
@endif


    <!-- Shop Keeper Welcome -->
    <div class="game-panel p-6 mb-8 max-w-2xl mx-auto">
        <div class="flex items-center gap-4">
            <div class="text-6xl">🧙‍♂️</div>
            <div class="flex-1">
                <p class="text-sm text-gray-700 text-smooth italic">
                    "Welcome, adventurer! Browse my wares and spend your hard-earned gold wisely!"
                </p>
            </div>
        </div>
    </div>

    <!-- Shop Items Grid -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

        @foreach($shopItems as $item)
        <div class="game-panel p-6 flex flex-col">
        @php
            $userCoins = auth()->user()->character->coins;
            $canAfford = $userCoins >= $item->price;
        @endphp


            <!-- Item Icon -->
            @if($item->item->icon)
                <div class="text-center mb-4">
                    <div class="w-24 h-24 mx-auto bg-gradient-to-br from-yellow-100 to-yellow-200 pixel-border flex items-center justify-center">
                        <span class="text-6xl">{{ $item->item->icon }}</span>
                    </div>
                </div>
            @endif

            <!-- Item Name -->
            <h2 class="font-bold text-center text-gray-800 text-lg mb-2 text-smooth">
                {{ $item->item->name }}
            </h2>

            <!-- Item Type Badge -->
            <div class="text-center mb-3">
                <span class="px-3 py-1 text-xs rounded pixel-border-sm
                    @if($item->item->type === 'hp_potion') bg-red-100 text-red-700
                    @elseif($item->item->type === 'xp_potion') bg-blue-100 text-blue-700
                    @elseif($item->item->type === 'cosmetic') bg-purple-100 text-purple-700
                    @else bg-gray-100 text-gray-700
                    @endif text-smooth">
                    {{ ucfirst(str_replace('_', ' ', $item->item->type)) }}
                </span>
            </div>

            <!-- Item Description -->
            @if($item->item->description)
                <p class="text-xs text-gray-600 text-center mb-4 text-smooth px-2">
                    {{ $item->item->description }}
                </p>
            @endif

            <!-- Item Effect -->
            <div class="parchment pixel-border-sm p-3 mb-4 text-center">
                @if($item->item->type === 'hp_potion')
                    <p class="text-sm font-bold text-red-700 text-smooth">
                        +{{ $item->item->effect_value }} ❤️ HP
                    </p>
                    <p class="text-xs text-gray-600 text-smooth mt-1">Restores health</p>
                @elseif($item->item->type === 'xp_potion')
                    <p class="text-sm font-bold text-blue-700 text-smooth">
                        +{{ $item->item->effect_value }} ⭐ XP
                    </p>
                    <p class="text-xs text-gray-600 text-smooth mt-1">Grants experience</p>
                @elseif($item->item->type === 'cosmetic')
                    <p class="text-sm font-bold text-purple-700 text-smooth">
                        ✨ COSMETIC
                    </p>
                    <p class="text-xs text-gray-600 text-smooth mt-1">Customize your hero</p>
                @endif
            </div>

            <!-- Price Display -->
            <div class="parchment pixel-border-sm p-3 mb-4 text-center bg-yellow-50">
                <div class="text-xs text-gray-600 text-smooth mb-1">PRICE</div>
                <div class="flex items-center justify-center gap-2">
                    <span class="text-3xl">💰</span>
                    <span class="text-2xl font-bold text-yellow-700">{{ $item->price }}</span>
                </div>
            </div>

            <!-- Purchase Form -->
            <form action="{{ route('shop.purchase', $item->id) }}"
                  method="POST"
                  class="mt-auto space-y-3">
                @csrf

                <!-- Quantity Selector -->
                <div class="flex items-center justify-center gap-2">
                    <label class="text-xs font-bold text-gray-700 text-smooth">QTY:</label>
                    <input type="number"
                           name="quantity"
                           value="1"
                           min="1"
                           max="99"
                           class="w-20 pixel-border-sm px-3 py-2 text-center text-sm text-smooth bg-white">
                </div>

                <!-- Buy Button -->
                <button type="submit"
                    @if(!$canAfford) disabled @endif
                    class="pixel-btn w-full py-3 text-xs
                        @if($canAfford)
                            bg-green-600 hover:bg-green-700 text-white
                        @else
                            bg-gray-400 text-gray-700 cursor-not-allowed opacity-60
                        @endif
                    ">
                    @if($canAfford)
                        🛒 PURCHASE
                    @else
                        ❌ NOT ENOUGH COINS
                    @endif
                </button>
            </form>

        </div>
        @endforeach

    </div>

@else

    <!-- Empty Shop -->
    <div class="game-panel p-12 text-center max-w-md mx-auto">
        <div class="text-6xl mb-4">🏪</div>
        <h2 class="text-xl text-yellow-600 mb-4">SHOP CLOSED</h2>
        <p class="text-sm text-gray-700 text-smooth mb-6">
            The shop is currently empty. Please check back later!
        </p>
        <a href="{{ route('dashboard') }}" 
           class="pixel-btn bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 text-xs inline-block">
            🏠 RETURN HOME
        </a>
    </div>

@endif

@endsection
