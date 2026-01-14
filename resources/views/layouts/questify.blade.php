<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questify</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    <!-- NAVBAR -->
    <nav class="bg-indigo-600 text-white p-4 flex justify-between items-center">
        
        <!-- Left -->
        <div class="font-bold text-lg">⚔️ Questify</div>

        <!-- Hamburger (mobile only) -->
        <button id="menuToggle"
            class="md:hidden text-2xl focus:outline-none">
            ☰
        </button>

        <!-- Desktop Menu -->
        <div class="hidden md:flex space-x-4 items-center">
            <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
            <a href="{{ route('tasks.index') }}" class="hover:underline">Tasks</a>
            <a href="{{ route('character.show') }}" class="hover:underline">Character</a>
            <a href="{{ route('inventory.index') }}" class="hover:underline">Inventory</a>
            <a href="{{ route('shop.index') }}" class="hover:underline">Shop</a>
            <a href="{{ route('activity.history') }}" class="hover:underline">Activity</a>
            <a href="{{ route('leaderboard.index') }}" class="hover:underline">Leaderboard</a>
            <a href="{{ route('forum.index') }}" class="hover:underline">Forum</a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                    Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- MOBILE MENU (hidden by default) -->
    <div id="mobileMenu" class="md:hidden hidden bg-indigo-700 text-white px-4 py-3 space-y-2">
        <a href="{{ route('dashboard') }}" class="block hover:underline">Dashboard</a>
        <a href="{{ route('tasks.index') }}" class="block hover:underline">Tasks</a>
        <a href="{{ route('character.show') }}" class="block hover:underline">Character</a>
        <a href="{{ route('inventory.index') }}" class="block hover:underline">Inventory</a>
        <a href="{{ route('shop.index') }}" class="block hover:underline">Shop</a>
        <a href="{{ route('activity.history') }}" class="block hover:underline">Activity</a>
        <a href="{{ route('leaderboard.index') }}" class="block hover:underline">Leaderboard</a>
        <a href="{{ route('forum.index') }}" class="block hover:underline">Forum</a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="bg-red-500 hover:bg-red-600 mt-2 w-full py-2 rounded">
                Logout
            </button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="container mx-auto p-4 sm:p-6">
        @yield('content')
    </div>

    <script>
        document.getElementById("menuToggle").onclick = () => {
            document.getElementById("mobileMenu").classList.toggle("hidden");
        };
    </script>

</body>
</html>
