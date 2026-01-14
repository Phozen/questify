@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">🏆 Leaderboard</h1>


{{-- =============================================
     DESKTOP TABLE VIEW
============================================= --}}
<div class="hidden sm:block bg-white shadow rounded-lg p-6 overflow-x-auto">
    <table class="w-full text-left">
        <thead>
            <tr class="border-b font-semibold">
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
            <tr class="border-b">
                <td class="p-3 font-bold">
                    @if($c->rank == 1) 🥇
                    @elseif($c->rank == 2) 🥈
                    @elseif($c->rank == 3) 🥉
                    @else {{ $c->rank }}
                    @endif
                </td>

                <td class="p-3">{{ $c->name }}</td>
                <td class="p-3">{{ $c->user->name }}</td>
                <td class="p-3">{{ $c->level }}</td>
                <td class="p-3">{{ $c->exp }}</td>
                <td class="p-3">{{ $c->hp }}</td>
                <td class="p-3">💰 {{ $c->coins }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>




{{-- =============================================
     MOBILE CARD VIEW
============================================= --}}
<div class="sm:hidden space-y-4">

    @foreach($characters as $c)
    <div class="bg-white shadow rounded-lg p-4">

        {{-- Rank + Character Name --}}
        <div class="flex justify-between items-center mb-3">
            <div class="text-2xl font-bold">
                @if($c->rank == 1) 🥇
                @elseif($c->rank == 2) 🥈
                @elseif($c->rank == 3) 🥉
                @else #{{ $c->rank }}
                @endif
            </div>

            <div class="text-lg font-semibold">
                {{ $c->name }}
            </div>
        </div>

        {{-- User --}}
        <p class="text-gray-600 text-sm mb-3">
            👤 {{ $c->user->name }}
        </p>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-2 gap-3 text-sm">

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">LEVEL</p>
                <p class="font-bold text-xl">{{ $c->level }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">EXP</p>
                <p class="font-bold text-xl">{{ $c->exp }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">HP</p>
                <p class="font-bold text-xl">{{ $c->hp }}</p>
            </div>

            <div class="bg-indigo-50 p-3 rounded-lg text-center shadow-sm">
                <p class="text-gray-500 text-xs">COINS</p>
                <p class="font-bold text-xl">💰 {{ $c->coins }}</p>
            </div>

        </div>

    </div>
    @endforeach

</div>

@endsection
