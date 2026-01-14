<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Questify') }}</title>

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
        
        .pixel-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        /* Game Panel */
        .game-panel {
            background: linear-gradient(135deg, #f5f5dc 0%, #e8e8c8 100%);
            border: 4px solid #000;
            box-shadow: 
                0 0 0 2px #8b7355,
                0 0 0 4px #000,
                0 8px 0 0 #000,
                8px 0 0 0 #000;
        }
        
        /* Input Field */
        .pixel-input {
            border: 3px solid #000;
            box-shadow: 
                3px 3px 0 0 #666 inset,
                0 0 0 1px #fff inset;
            background: #fff;
        }
        
        .pixel-input:focus {
            outline: none;
            box-shadow: 
                3px 3px 0 0 #4f46e5 inset,
                0 0 0 2px #818cf8 inset;
        }
        
        /* Smooth text for smaller sizes */
        .text-smooth {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        
        /* Animated stars background */
        @keyframes twinkle {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }
        
        .star {
            position: absolute;
            background: white;
            width: 2px;
            height: 2px;
            animation: twinkle 3s infinite;
        }
    </style>
</head>

<body class="min-h-screen bg-gradient-to-b from-blue-900 via-purple-900 to-indigo-900 flex flex-col items-center px-4 py-8 relative overflow-y-auto">

    <!-- Animated Stars Background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        @for($i = 0; $i < 50; $i++)
            <div class="star" style="
                left: {{ rand(0, 100) }}%;
                top: {{ rand(0, 100) }}%;
                animation-delay: {{ rand(0, 3000) }}ms;
            "></div>
        @endfor
    </div>

    <div class="w-full max-w-md relative z-10">

        <!-- Logo / Branding -->
        <div class="text-center mb-8">
            <div class="inline-block game-panel p-6 mb-4">
                <div class="text-6xl mb-2">⚔️</div>
            </div>
            <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">QUESTIFY</h1>
            <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent mb-2"></div>
            <p class="text-xs sm:text-sm text-indigo-200 text-smooth">Level up your productivity</p>
        </div>

        <!-- Auth Card -->
        <div class="game-panel p-6 sm:p-8">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="text-center mt-6">
            <p class="text-xs text-indigo-300 text-smooth">© 2026 Questify</p>
        </div>

    </div>

</body>
</html>
