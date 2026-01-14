@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">🏠 ADVENTURE HQ</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

@if(isset($character))

<div class="grid gap-6 lg:grid-cols-3">
    
    <!-- LEFT COLUMN: CHARACTER CARD -->
    <div class="lg:col-span-1">
        <div class="game-panel p-6">
            
            <!-- Character Name -->
            <div class="text-center mb-4">
                <h2 class="text-lg text-yellow-600 mb-2">{{ $character->name ?? 'HERO' }}</h2>
                <div class="h-0.5 w-24 mx-auto bg-yellow-600"></div>
            </div>

            <!-- Character Avatar -->
            <div class="flex justify-center mb-6">
                <div class="relative">
                    <!-- Avatar Container with pixel border -->
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-200 to-blue-300 pixel-border flex items-center justify-center">
                        <div class="absolute -top-1 text-8xl">{{ $character->sprite ?? '🧙' }}</div>
                        
                        <!-- Equipped Cosmetic -->
                        @if($character->equippedCosmetic)
                            <div class="absolute -top-2 text-2xl animate-bounce">
                                {{ $character->equippedCosmetic->icon }}
                            </div>
                        @endif
                    </div>
                    
                    <!-- Level Badge -->
                    <div class="absolute -top-3 -right-3 bg-yellow-500 text-black w-12 h-12 rounded-full pixel-border-sm flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-xs">LV</div>
                            <div class="text-sm font-bold">{{ $character->level }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="space-y-3 mb-6">
                
                <!-- HP Bar -->
                <div>
                    <div class="flex justify-between text-xs mb-1 text-smooth">
                        <span class="text-red-600 font-bold">❤️ HP</span>
                        <span class="text-gray-700 font-bold">{{ $character->hp }}/{{ 100 + (($character->level - 1) * 10) }}</span>
                    </div>
                    <div class="stat-bar h-4 rounded overflow-hidden">
                        <div class="stat-fill h-full bg-gradient-to-r from-red-500 to-red-600 transition-all duration-500" 
                             style="width: {{ min(100, ($character->hp / (100 + (($character->level - 1) * 10))) * 100) }}%">
                        </div>
                    </div>
                </div>

                <!-- XP Bar -->
                @php
                    $xpNeeded = $character->level * 100;
                    $xpPercent = min(100, ($character->exp / $xpNeeded) * 100);
                @endphp
                <div>
                    <div class="flex justify-between text-xs mb-1 text-smooth">
                        <span class="text-blue-600 font-bold">⭐ XP</span>
                        <span class="text-gray-700 font-bold">{{ $character->exp }}/{{ $xpNeeded }}</span>
                    </div>
                    <div class="stat-bar h-4 rounded overflow-hidden">
                        <div class="stat-fill h-full bg-gradient-to-r from-blue-500 to-purple-600 transition-all duration-500" 
                             style="width: {{ $xpPercent }}%">
                        </div>
                    </div>
                </div>

                <!-- Coins -->
                <div class="pixel-border-sm bg-yellow-50 p-3 text-center">
                    <span class="text-2xl">💰</span>
                    <span class="text-xl font-bold text-yellow-700 ml-2">{{ $character->coins }}</span>
                    <div class="text-xs text-gray-600 text-smooth mt-1">GOLD COINS</div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-2">
                <a href="{{ route('character.show') }}" 
                   class="block pixel-btn bg-purple-600 hover:bg-purple-700 text-white text-center py-3 text-xs">
                    🧙 VIEW HERO
                </a>
                <a href="{{ route('inventory.index') }}" 
                   class="block pixel-btn bg-amber-600 hover:bg-amber-700 text-white text-center py-3 text-xs">
                    🎒 INVENTORY
                </a>
            </div>
        </div>
    </div>

    <!-- RIGHT COLUMN: QUEST BOARD -->
    <div class="lg:col-span-2">
        <div class="game-panel p-6">
            
            <!-- Quest Board Header -->
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center space-x-3">
                    <span class="text-3xl">📋</span>
                    <div>
                        <h2 class="text-lg text-yellow-600">QUEST BOARD</h2>
                        <p class="text-xs text-gray-600 text-smooth">Active Missions</p>
                    </div>
                </div>
                <a href="{{ route('tasks.index') }}" 
                   class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-4 py-2 text-xs">
                    VIEW ALL →
                </a>
            </div>

            <!-- Quest List -->
            @if($upcomingTasks->isEmpty())
                <div class="parchment pixel-border-sm p-8 text-center">
                    <div class="text-6xl mb-4 opacity-50">📜</div>
                    <p class="text-gray-600 text-sm text-smooth">No active quests!</p>
                    <p class="text-gray-500 text-xs text-smooth mt-2">Visit the Quest Board to accept new missions</p>
                </div>
            @else
                <div class="space-y-3">
                    @foreach($upcomingTasks->take(5) as $task)
                        <div class="parchment pixel-border-sm p-4 hover:shadow-lg transition-shadow">
                            <div class="flex items-start justify-between gap-4">
                                
                                <!-- Quest Info -->
                                <div class="flex-1">
                                    <div class="flex items-center gap-2 mb-2">
                                        <!-- Difficulty Icon -->
                                        @if($task->difficulty === 'Hard')
                                            <span class="text-lg">💀</span>
                                        @elseif($task->difficulty === 'Medium')
                                            <span class="text-lg">⚔️</span>
                                        @else
                                            <span class="text-lg">🗡️</span>
                                        @endif
                                        
                                        <h3 class="font-bold text-gray-800 text-sm text-smooth">
                                            {{ $task->title }}
                                        </h3>
                                    </div>

                                    <div class="flex flex-wrap gap-2 text-xs text-smooth">
                                        <!-- Category Badge -->
                                        <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded pixel-border-sm">
                                            {{ $task->category->name ?? 'Quest' }}
                                        </span>
                                        
                                        <!-- Difficulty Badge -->
                                        <span class="px-2 py-1 rounded pixel-border-sm
                                            @if($task->difficulty === 'Hard') bg-red-100 text-red-700
                                            @elseif($task->difficulty === 'Medium') bg-yellow-100 text-yellow-700
                                            @else bg-green-100 text-green-700
                                            @endif">
                                            {{ $task->difficulty }}
                                        </span>

                                        <!-- Due Date -->
                                        @if($task->due_date)
                                            @php
                                                $daysUntil = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($task->due_date), false);
                                                $isOverdue = $daysUntil < 0;
                                            @endphp
                                            <span class="px-2 py-1 rounded pixel-border-sm
                                                @if($isOverdue) bg-red-100 text-red-700
                                                @elseif($daysUntil <= 2) bg-orange-100 text-orange-700
                                                @else bg-gray-100 text-gray-700
                                                @endif">
                                                ⏰ {{ $isOverdue ? 'OVERDUE!' : \Carbon\Carbon::parse($task->due_date)->format('M d') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Quest Arrow -->
                                <div class="text-2xl opacity-30">➤</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if($upcomingTasks->count() > 5)
                    <div class="text-center mt-4">
                        <a href="{{ route('tasks.index') }}" 
                           class="text-yellow-600 hover:text-yellow-700 text-xs text-smooth underline">
                            + {{ $upcomingTasks->count() - 5 }} more quests available
                        </a>
                    </div>
                @endif
            @endif
        </div>

        <!-- Quick Stats Row -->
        <div class="grid grid-cols-3 gap-3 mt-6">
            <div class="game-panel p-4 text-center">
                <div class="text-2xl mb-1">📋</div>
                <div class="text-xl font-bold text-gray-800">{{ $upcomingTasks->count() }}</div>
                <div class="text-xs text-gray-600 text-smooth">Active</div>
            </div>
            <div class="game-panel p-4 text-center">
                <div class="text-2xl mb-1">✅</div>
                <div class="text-xl font-bold text-green-600">{{ auth()->user()->tasks()->where('status', 'Completed')->count() ?? 0 }}</div>
                <div class="text-xs text-gray-600 text-smooth">Done</div>
            </div>
            <div class="game-panel p-4 text-center">
                <div class="text-2xl mb-1">⭐</div>
                <div class="text-xl font-bold text-purple-600">{{ $character->level }}</div>
                <div class="text-xs text-gray-600 text-smooth">Level</div>
            </div>
        </div>
    </div>

</div>

@else
    <div class="game-panel p-12 text-center max-w-md mx-auto">
        <div class="text-6xl mb-4">🧙</div>
        <h2 class="text-xl text-yellow-600 mb-4">NO CHARACTER FOUND</h2>
        <p class="text-sm text-gray-700 text-smooth mb-6">Create your hero to begin your adventure!</p>
        <a href="{{ route('character.show') }}" 
           class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 text-xs inline-block">
            CREATE HERO
        </a>
    </div>
@endif

@endsection
