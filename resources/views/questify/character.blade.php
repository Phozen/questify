@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">🧙 HERO</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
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

@if ($character)
    
    <div class="max-w-4xl mx-auto">
        <div class="game-panel p-8">
            
            <div class="grid md:grid-cols-2 gap-8">
                
                <!-- LEFT: Character Display -->
                <div>
                    <!-- Character Name Banner -->
                    <div class="parchment pixel-border-sm p-4 mb-6 text-center">
                        <h2 class="text-2xl font-bold text-yellow-700 mb-1">
                            {{ $character->name }}
                        </h2>
                        <div class="text-xs text-gray-600 text-smooth">THE ADVENTURER</div>
                    </div>

                    <!-- Character Avatar -->
                    <div class="flex justify-center mb-6">
                        <div class="relative">
                            <!-- Avatar Container -->
                            <div class="w-48 h-48 bg-gradient-to-br from-blue-200 to-blue-300 pixel-border flex items-center justify-center relative overflow-hidden">
                                <!-- Background Pattern -->
                                <div class="absolute inset-0 opacity-10" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(0,0,0,.1) 10px, rgba(0,0,0,.1) 20px);"></div>
                                
                                <!-- Character Base -->
                                <div class="absolute -top-6 text-9xl relative z-10">
                                    {{ $character->sprite }}
                                </div>
                                
                                <!-- Equipped Cosmetic -->
                                @if($character->equippedCosmetic)
                                    <div class="absolute -top-1 text-4xl animate-bounce z-20">
                                        {{ $character->equippedCosmetic->icon }}
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Level Badge -->
                            <div class="absolute -bottom-10 left-1/2 transform -translate-x-1/2 bg-yellow-500 text-black px-6 py-2 rounded-full pixel-border-sm">
                                <span class="text-xs font-bold">LEVEL {{ $character->level }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Equipped Cosmetic Info -->
                    @if($character->equippedCosmetic)
                        <div class="parchment pixel-border-sm p-3 text-center">
                            <div class="text-2xl mb-1">{{ $character->equippedCosmetic->icon }}</div>
                            <p class="text-sm font-bold text-purple-700 text-smooth">
                                {{ $character->equippedCosmetic->name }}
                            </p>
                            <p class="text-xs text-gray-600 text-smooth">EQUIPPED</p>
                        </div>
                    @else
                        <div class="parchment pixel-border-sm p-3 text-center">
                            <p class="text-sm text-gray-600 text-smooth">No cosmetic equipped</p>
                            <a href="{{ route('shop.index') }}" class="text-xs text-purple-600 hover:underline text-smooth">
                                Visit Shop →
                            </a>
                        </div>
                    @endif
                </div>

                <!-- RIGHT: Character Stats -->
                <div class="space-y-4">
                    
                    <!-- Stats Header -->
                    <div class="parchment pixel-border-sm p-4 text-center">
                        <h3 class="text-lg font-bold text-yellow-700">CHARACTER STATS</h3>
                    </div>

                    <!-- HP Stat -->
                    <div class="game-panel bg-red-50 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">❤️</span>
                                <span class="text-sm font-bold text-red-700 text-smooth">HEALTH POINTS</span>
                            </div>
                            <span class="text-lg font-bold text-red-700">{{ $character->hp }}</span>
                        </div>
                        <div class="stat-bar h-6 rounded overflow-hidden">
                            @php
                                $maxHp = 100 + (($character->level - 1) * 10);
                                $hpPercent = min(100, ($character->hp / $maxHp) * 100);
                            @endphp
                            <div class="stat-fill h-full bg-gradient-to-r from-red-500 to-red-600 transition-all duration-500 flex items-center justify-center text-white text-xs font-bold" 
                                 style="width: {{ $hpPercent }}%">
                                {{ $character->hp }}/{{ $maxHp }}
                            </div>
                        </div>
                    </div>

                    <!-- XP Stat -->
                    <div class="game-panel bg-blue-50 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl">⭐</span>
                                <span class="text-sm font-bold text-blue-700 text-smooth">EXPERIENCE</span>
                            </div>
                            <span class="text-lg font-bold text-blue-700">{{ $character->exp }}</span>
                        </div>
                        
                        @php
                            $xpNeeded = $character->level * 100;
                            $xpPercent = min(100, ($character->exp / $xpNeeded) * 100);
                        @endphp
                        
                        <div class="stat-bar h-6 rounded overflow-hidden">
                            <div class="stat-fill h-full bg-gradient-to-r from-blue-500 to-purple-600 transition-all duration-500 flex items-center justify-center text-white text-xs font-bold" 
                                 style="width: {{ $xpPercent }}%">
                                {{ $character->exp }}/{{ $xpNeeded }}
                            </div>
                        </div>
                        
                        <p class="text-xs text-gray-600 text-smooth mt-2 text-center">
                            {{ round($xpPercent, 1) }}% to Level {{ $character->level + 1 }}
                        </p>
                    </div>

                    <!-- Gold Stat -->
                    <div class="game-panel bg-yellow-50 p-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="text-3xl">💰</span>
                                <span class="text-sm font-bold text-yellow-700 text-smooth">GOLD COINS</span>
                            </div>
                            <span class="text-2xl font-bold text-yellow-700">{{ $character->coins }}</span>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="space-y-2 pt-4">
                        <a href="{{ route('tasks.index') }}" 
                           class="block pixel-btn bg-green-600 hover:bg-green-700 text-white text-center py-3 text-xs">
                            📋 VIEW QUESTS
                        </a>
                        <a href="{{ route('shop.index') }}" 
                           class="block pixel-btn bg-yellow-600 hover:bg-yellow-700 text-white text-center py-3 text-xs">
                            🏪 VISIT SHOP
                        </a>
                        <a href="{{ route('inventory.index') }}" 
                           class="block pixel-btn bg-amber-600 hover:bg-amber-700 text-white text-center py-3 text-xs">
                            🎒 OPEN INVENTORY
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

@else
    
    <!-- CHARACTER CREATION -->
    <div class="max-w-2xl mx-auto">
        <div class="game-panel p-8">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-6xl mb-4">🧙</div>
                <h2 class="text-2xl text-yellow-600 mb-3">CREATE YOUR HERO</h2>
                <p class="text-sm text-gray-700 text-smooth">
                    Begin your adventure by creating your character!
                </p>
            </div>

            <form action="{{ route('character.store') }}" method="POST" class="max-w-md mx-auto">
                @csrf

                <!-- Name Input -->
                <div class="mb-6">
                    <label class="block text-sm font-bold mb-3 text-gray-700 text-smooth text-center">
                        ✨ HERO NAME
                    </label>
                    <input type="text" name="name" placeholder="Enter hero name" required
                        class="w-full pixel-border px-4 py-3 text-center text-lg text-smooth bg-white">
                </div>

                <!-- Character Selector -->
                <div class="parchment pixel-border-sm p-6 mb-6">
                    <p class="text-sm font-bold mb-4 text-gray-700 text-smooth text-center">
                        🎭 CHOOSE YOUR AVATAR
                    </p>

                    @php
                        $sprites = ['🧍‍♂️','🧍🏻‍♂️','🧍🏼‍♂️','🧍🏽‍♂️','🧍🏾‍♂️','🧍🏿‍♂️','🧍‍♀️','🧍🏻‍♀️','🧍🏼‍♀️','🧍🏽‍♀️','🧍🏾‍♀️','🧍🏿‍♀️'];
                    @endphp

                    <input type="hidden" name="sprite" id="spriteInput" value="{{ $sprites[0] }}">

                    <div class="flex items-center justify-center gap-6">
                        
                        <!-- Left Arrow -->
                        <button type="button" id="prevSprite"
                            class="pixel-btn bg-gray-600 hover:bg-gray-700 text-white text-3xl px-4 py-3">
                            ◀
                        </button>

                        <!-- Character Display -->
                        <div class="w-32 h-32 bg-gradient-to-br from-blue-200 to-blue-300 pixel-border flex items-center justify-center">
                            <div id="spriteDisplay" class="text-8xl">{{ $sprites[0] }}</div>
                        </div>

                        <!-- Right Arrow -->
                        <button type="button" id="nextSprite"
                            class="pixel-btn bg-gray-600 hover:bg-gray-700 text-white text-3xl px-4 py-3">
                            ▶
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white w-full py-4 text-sm">
                    ⚔️ CREATE CHARACTER
                </button>
            </form>
        </div>
    </div>

    <!-- Character Selection Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sprites = @json($sprites);
            let index = 0;

            const spriteDisplay = document.getElementById('spriteDisplay');
            const spriteInput = document.getElementById('spriteInput');

            document.getElementById('nextSprite').addEventListener('click', () => {
                index = (index + 1) % sprites.length;
                spriteDisplay.textContent = sprites[index];
                spriteInput.value = sprites[index];
            });

            document.getElementById('prevSprite').addEventListener('click', () => {
                index = (index - 1 + sprites.length) % sprites.length;
                spriteDisplay.textContent = sprites[index];
                spriteInput.value = sprites[index];
            });
        });
    </script>

@endif

@endsection
