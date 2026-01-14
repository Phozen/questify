@extends('layouts.guest')

@section('content')

    <div class="text-center mb-6">
        <h2 class="text-lg sm:text-xl text-yellow-600 mb-2">HERO LOGIN</h2>
        <div class="h-0.5 w-24 mx-auto bg-yellow-600 mb-4"></div>
        <p class="text-xs text-gray-600 text-smooth">Enter your credentials to continue your quest</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="pixel-border-sm bg-green-100 text-green-800 p-3 mb-4 text-center">
            <p class="text-xs text-smooth">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                📧 EMAIL ADDRESS
            </label>
            <input id="email" 
                   type="email" 
                   name="email"
                   value="{{ old('email') }}"
                   required 
                   autofocus
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900">
            
            @error('email')
                <p class="text-red-600 text-xs mt-2 text-smooth">⚠️ {{ $message }}</p>
            @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                🔒 PASSWORD
            </label>
            <input id="password" 
                   type="password" 
                   name="password" 
                   required
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900">

            @error('password')
                <p class="text-red-600 text-xs mt-2 text-smooth">⚠️ {{ $message }}</p>
            @enderror
        </div>

        <!-- Remember Me -->
        <div class="flex items-center gap-2">
            <input id="remember_me" 
                   type="checkbox" 
                   name="remember"
                   class="w-4 h-4 pixel-border-sm bg-white">
            <label for="remember_me" class="text-xs text-gray-700 text-smooth">
                Remember me
            </label>
        </div>

        <!-- Login Button -->
        <button type="submit"
                class="pixel-btn bg-green-600 hover:bg-green-700 text-white w-full py-3 text-xs mt-6">
            ⚔️ ENTER GAME
        </button>

        <!-- Forgot Password 
        @if (Route::has('password.request'))
            <div class="text-center mt-4">
                <a href="{{ route('password.request') }}"
                   class="text-xs text-purple-600 hover:text-purple-700 underline text-smooth">
                    Forgot password?
                </a>
            </div>
        @endif
        -->
        
        <!-- Register Link -->
        @if (Route::has('register'))
            <div class="pixel-border-sm bg-indigo-50 p-4 mt-4 text-center">
                <p class="text-xs text-gray-700 text-smooth mb-2">
                    New adventurer?
                </p>
                <a href="{{ route('register') }}" 
                   class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 text-xs inline-block">
                    ✨ CREATE HERO
                </a>
            </div>
        @endif

    </form>

@endsection
