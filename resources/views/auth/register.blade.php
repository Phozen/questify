@extends('layouts.guest')

@section('content')

    <div class="text-center mb-6">
        <div class="text-5xl mb-3">🛡️</div>
        <h2 class="text-lg sm:text-xl text-yellow-600 mb-2">CREATE YOUR HERO</h2>
        <div class="h-0.5 w-24 mx-auto bg-yellow-600 mb-4"></div>
        <p class="text-xs text-gray-600 text-smooth">Begin your journey and forge your destiny</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                🧙 USERNAME
            </label>
            <input id="name" 
                   type="text" 
                   name="name" 
                   value="{{ old('name') }}" 
                   required 
                   autofocus
                   placeholder="Enter your username"
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900 placeholder-gray-400">

            @error('name')
                <p class="text-red-600 text-xs mt-2 text-smooth">⚠️ {{ $message }}</p>
            @enderror
        </div>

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
                   placeholder="your@email.com"
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900 placeholder-gray-400">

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
                   placeholder="Create a strong password"
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900 placeholder-gray-400">

            @error('password')
                <p class="text-red-600 text-xs mt-2 text-smooth">⚠️ {{ $message }}</p>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-xs font-bold mb-2 text-gray-700 text-smooth">
                ✅ CONFIRM PASSWORD
            </label>
            <input id="password_confirmation" 
                   type="password" 
                   name="password_confirmation" 
                   required
                   placeholder="Re-enter your password"
                   class="pixel-input w-full px-3 py-2 text-sm text-smooth text-gray-900 placeholder-gray-400">

            @error('password_confirmation')
                <p class="text-red-600 text-xs mt-2 text-smooth">⚠️ {{ $message }}</p>
            @enderror
        </div>

        <!-- Register Button -->
        <button type="submit"
                class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white w-full py-3 text-xs mt-6">
            ⚔️ BEGIN ADVENTURE
        </button>

        <!-- Already Registered -->
        <div class="pixel-border-sm bg-indigo-50 p-4 mt-4 text-center">
            <p class="text-xs text-gray-700 text-smooth mb-2">
                Already have a hero?
            </p>
            <a href="{{ route('login') }}" 
               class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-6 py-2 text-xs inline-block">
                🚪 LOGIN
            </a>
        </div>

    </form>

@endsection
