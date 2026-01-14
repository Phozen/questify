@extends('layouts.guest')

@section('content')

    <div class="text-center mb-6">
        <h2 class="text-lg sm:text-xl text-yellow-600 mb-2">WELCOME ADVENTURER</h2>
        <div class="h-0.5 w-24 mx-auto bg-yellow-600 mb-4"></div>
        <p class="text-xs text-gray-600 text-smooth">
            Forge your destiny and begin your heroic journey
        </p>
    </div>

    @if(Route::has('login'))
        <div class="flex flex-col gap-3">

            @auth
                <a href="{{ url('/dashboard') }}"
                   class="pixel-btn bg-green-600 hover:bg-green-700 text-white py-3 text-xs text-center">
                    🗺️ ENTER THE REALM
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white py-3 text-xs text-center">
                    ⚔️ HERO LOGIN
                </a>

                @if(Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="pixel-btn bg-yellow-600 hover:bg-yellow-700 text-black py-3 text-xs text-center">
                        ✨ CREATE HERO
                    </a>
                @endif
            @endauth

        </div>
    @endif

    <div class="pixel-border-sm bg-indigo-50 p-4 mt-6 text-center">
        <p class="text-xs text-gray-700 text-smooth mb-1">
            Turn your everyday tasks into an epic RPG journey.
        </p>
        <p class="text-xs text-gray-500 text-smooth">
            Level up. Complete quests. Become legendary.
        </p>
    </div>

@endsection
