<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questify - Pixel Adventure</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Pixel Art Font */
        @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap');
        
        body {
            font-family: 'Press Start 2P', cursive;
            image-rendering: pixelated;
            image-rendering: -moz-crisp-edges;
            image-rendering: crisp-edges;
        }
        
        /* Pixel Border Effect */
        .pixel-border {
            border: 4px solid #000;
            box-shadow: 
                0 0 0 2px #fff inset,
                0 4px 0 0 #000,
                4px 0 0 0 #000;
        }
        
        .pixel-border-sm {
            border: 3px solid #000;
            box-shadow: 0 0 0 1px #fff inset;
        }
        
        /* Retro Button */
        .pixel-btn {
            border: 3px solid #000;
            box-shadow: 
                -3px -3px 0 0 #fff inset,
                3px 3px 0 0 #666 inset,
                0 4px 0 0 #000;
            transition: all 0.1s;
            cursor: pointer;
        }
        
        .pixel-btn:active {
            box-shadow: 
                3px 3px 0 0 #666 inset,
                0 2px 0 0 #000;
            transform: translateY(2px);
        }
        
        /* HP/XP Bar */
        .stat-bar {
            border: 2px solid #000;
            background: #1a1a1a;
            box-shadow: 0 0 0 1px #fff inset;
        }
        
        .stat-fill {
            box-shadow: 
                -1px -1px 0 0 rgba(255,255,255,0.5) inset,
                1px 1px 0 0 rgba(0,0,0,0.5) inset;
        }
        
        /* Card Container */
        .game-panel {
            background: linear-gradient(135deg, #f5f5dc 0%, #e8e8c8 100%);
            border: 4px solid #000;
            box-shadow: 
                0 0 0 2px #8b7355,
                0 0 0 4px #000,
                0 8px 0 0 #000,
                8px 0 0 0 #000;
        }
        
        /* Scroll/Parchment Effect */
        .parchment {
            background: 
                linear-gradient(to bottom, rgba(139,115,85,0.1) 0%, transparent 10%, transparent 90%, rgba(139,115,85,0.1) 100%),
                repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(139,115,85,0.03) 2px, rgba(139,115,85,0.03) 4px),
                linear-gradient(135deg, #f5deb3 0%, #f4e9d8 100%);
        }
        
        /* Smooth text for smaller sizes */
        .text-smooth {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        
        /* Pixelated images */
        img, .pixel-img {
            image-rendering: pixelated;
            image-rendering: -moz-crisp-edges;
            image-rendering: crisp-edges;
        }

        .disabled-link {
            pointer-events: none;
            opacity: 0.4;
            filter: grayscale(100%);
        }

    </style>

    <style>
        input,
        select,
        textarea {
            color: #1f2937; /* Tailwind gray-800 */
        }

        /* Optional: improve placeholder visibility */
        input::placeholder,
        textarea::placeholder {
            color: #6b7280; /* Tailwind gray-500 */
        }
    </style>

</head>

<!-- FIX APPLIED HERE: flex + min-h-screen -->
<body class="bg-gradient-to-b from-blue-500 via-purple-700 to-indigo-900 text-white min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-blue-100 border-b-4 border-yellow-500 shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                
                <!-- Logo -->
                <div class="flex items-center space-x-2">
                    <span class="text-yellow-400 text-2xl">⚔️</span>
                    <span class="text-gray-900 text-sm sm:text-base">QUESTIFY</span>
                </div>

                <!-- Hamburger (mobile) -->
                <button id="menuToggle" class="md:hidden text-2xl text-gray-800 hover:text-gray-300">
                    ☰
                </button>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-1 text-xs">
                    <a href="{{ route('dashboard') }}" class="pixel-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">🏠 HOME</a>
                    <a href="{{ route('tasks.index') }}" class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">📋 QUESTS</a>
                    <a href="{{ route('character.show') }}" class="pixel-btn bg-purple-600 hover:bg-purple-700 text-white px-3 py-2">🧙 HERO</a>
                    <a href="{{ route('inventory.index') }}" class="pixel-btn bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">🎒 BAG</a>
                    <a href="{{ route('shop.index') }}" class="pixel-btn bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">🏪 SHOP</a>
                    <a href="{{ route('leaderboard.index') }}" class="pixel-btn bg-red-600 hover:bg-red-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">🏆 RANKS</a>
                    <a href="{{ route('activity.history') }}" class="pixel-btn bg-pink-600 hover:bg-pink-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">📜 ACTIVITY</a>
                    <a href="{{ route('forum.index') }}" class="pixel-btn bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 {{ !$hasCharacter ? 'disabled-link' : '' }}">💬 FORUM</a>
                    <a href="{{ route('profile.edit') }}" class="pixel-btn bg-gray-600 hover:bg-gray-700 text-white px-3 py-2">⚙️ PROFILE</a>

                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="pixel-btn bg-red-700 hover:bg-red-800 text-white px-3 py-2">🚪 EXIT</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- MOBILE MENU -->
    <div id="mobileMenu" class="md:hidden hidden bg-black border-b-4 border-yellow-500">
        <div class="container mx-auto px-4 py-3 space-y-2 text-xs">
            <a href="{{ route('dashboard') }}" class="block pixel-btn bg-blue-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">🏠 HOME</a>
            <a href="{{ route('tasks.index') }}" class="block pixel-btn bg-green-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">📋 QUESTS</a>
            <a href="{{ route('character.show') }}" class="block pixel-btn bg-purple-600 text-white px-3 py-2 text-center">🧙 HERO</a>
            <a href="{{ route('inventory.index') }}" class="block pixel-btn bg-amber-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">🎒 BAG</a>
            <a href="{{ route('shop.index') }}" class="block pixel-btn bg-yellow-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">🏪 SHOP</a>
            <a href="{{ route('leaderboard.index') }}" class="block pixel-btn bg-red-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">🏆 RANKS</a>
            <a href="{{ route('activity.history') }}" class="block pixel-btn bg-pink-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">📜 ACTIVITY</a>
            <a href="{{ route('forum.index') }}" class="block pixel-btn bg-indigo-600 text-white px-3 py-2 text-center {{ !$hasCharacter ? 'disabled-link' : '' }}">💬 FORUM</a>
            <a href="{{ route('profile.edit') }}" class="block pixel-btn bg-gray-600 text-white px-3 py-2 text-center">⚙️ PROFILE</a>

            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full pixel-btn bg-red-700 text-white px-3 py-2">🚪 EXIT</button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT (FIX APPLIED: flex-grow) -->
    <main class="flex-grow">
        <div class="container mx-auto px-4 py-6 sm:py-8">
            @yield('content')
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-blue-100 border-t-4 border-yellow-500 text-center py-4">
        <p class="text-gray-900 text-xs">© 2026 QUESTIFY</p>
    </footer>

    <script>
        document.getElementById("menuToggle")?.addEventListener("click", () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        });
    </script>

</body>
</html>
