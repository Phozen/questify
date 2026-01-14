@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">🏆 LEADERBOARD</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

{{-- ================================
     CURRENT USER SECTION
================================ --}}
@if($currentUserCharacter)
<div class="game-panel p-6 mb-8 border-yellow-600 bg-yellow-50">

    <h2 class="text-center text-sm text-yellow-700 font-bold mb-4">⭐ YOUR STATS</h2>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

        <!-- Rank -->
        <div class="text-center">
            <p class="text-xs text-gray-600 text-smooth">RANK</p>
            <p class="text-4xl font-extrabold text-gray-800 mt-1">
                @if($currentUserCharacter->rank == 1) 🥇
                @elseif($currentUserCharacter->rank == 2) 🥈
                @elseif($currentUserCharacter->rank == 3) 🥉
                @else #{{ $currentUserCharacter->rank }}
                @endif
            </p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 flex-1">

            <div class="parchment p-3 pixel-border-sm text-center">
                <p class="text-xs text-gray-600 text-smooth">LEVEL</p>
                <p class="text-lg font-bold text-gray-800">{{ $currentUserCharacter->level }}</p>
            </div>

            <div class="parchment p-3 pixel-border-sm text-center">
                <p class="text-xs text-gray-600 text-smooth">EXP</p>
                <p class="text-lg font-bold text-gray-800">{{ $currentUserCharacter->exp }}</p>
            </div>

            <div class="parchment p-3 pixel-border-sm text-center">
                <p class="text-xs text-gray-600 text-smooth">HP</p>
                <p class="text-lg font-bold text-gray-800">{{ $currentUserCharacter->hp }}</p>
            </div>

            <div class="parchment p-3 pixel-border-sm text-center">
                <p class="text-xs text-gray-600 text-smooth">COINS</p>
                <p class="text-lg font-bold text-gray-800">💰 {{ $currentUserCharacter->coins }}</p>
            </div>

        </div>
    </div>
</div>
@endif

{{-- ================================
     DESKTOP TABLE (>= SM)
================================ --}}
<div class="hidden sm:block game-panel p-6 mb-10">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b text-gray-700 text-xs uppercase">
                <th class="p-3">Rank</th>
                <th class="p-3">Character</th>
                <th class="p-3">User</th>
                <th class="p-3">Level</th>
                <th class="p-3">EXP</th>
                <th class="p-3">HP</th>
                <th class="p-3">Coins</th>
            </tr>
        </thead>

        <tbody>
            @foreach($characters as $c)
            @php $isCurrent = $currentUserCharacter && $currentUserCharacter->id === $c->id; @endphp

            <tr class="border-b 
                @if($isCurrent) bg-yellow-50 border-yellow-600 font-semibold @endif
            ">
                <td class="p-3 font-bold text-gray-700">
                    @if($c->rank == 1) 🥇
                    @elseif($c->rank == 2) 🥈
                    @elseif($c->rank == 3) 🥉
                    @else {{ $c->rank }}
                    @endif
                </td>
                <td class="p-3 text-gray-700">
                    {{ $c->name }}
                    @if($isCurrent) <span class="text-yellow-600 ml-1">⭐</span> @endif
                </td>
                <td class="p-3 text-gray-700">{{ $c->user->name }}</td>
                <td class="p-3 text-gray-700">{{ $c->level }}</td>
                <td class="p-3 text-gray-700">{{ $c->exp }}</td>
                <td class="p-3 text-gray-700">{{ $c->hp }}</td>
                <td class="p-3 text-gray-700">{{ $c->coins }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- ================================
     MOBILE CARDS (<= SM)
================================ --}}
<div class="sm:hidden space-y-4">
    @foreach($characters as $c)
    @php $isCurrent = $currentUserCharacter && $currentUserCharacter->id === $c->id; @endphp

    <div class="game-panel p-6 @if($isCurrent) border-yellow-600 bg-yellow-50 @endif">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-3">
            <div class="text-2xl font-extrabold">
                @if($c->rank == 1) 🥇
                @elseif($c->rank == 2) 🥈
                @elseif($c->rank == 3) 🥉
                @else #{{ $c->rank }}
                @endif
            </div>

            <div class="font-semibold text-base">
                {{ $c->name }}
                @if($isCurrent) <span class="text-yellow-600">⭐</span> @endif
            </div>
        </div>

        <p class="text-gray-600 text-xs text-smooth mb-3">
            👤 {{ $c->user->name }}
        </p>

        <!-- Stats -->
        <div class="grid grid-cols-2 gap-3 text-center text-sm">
            <div class="parchment p-3 pixel-border-sm">
                <p class="text-xs text-gray-600">LEVEL</p>
                <p class="font-bold text-gray-800">{{ $c->level }}</p>
            </div>
            
            <div class="parchment p-3 pixel-border-sm">
                <p class="text-xs text-gray-600">EXP</p>
                <p class="font-bold text-gray-800">{{ $c->exp }}</p>
            </div>

            <div class="parchment p-3 pixel-border-sm">
                <p class="text-xs text-gray-600">HP</p>
                <p class="font-bold text-gray-800">{{ $c->hp }}</p>
            </div>

            <div class="parchment p-3 pixel-border-sm">
                <p class="text-xs text-gray-600">COINS</p>
                <p class="font-bold text-gray-800">💰 {{ $c->coins }}</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection
