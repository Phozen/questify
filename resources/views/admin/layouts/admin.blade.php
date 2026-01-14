<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Questify</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- MOBILE TOP BAR -->
        <div class="md:hidden bg-gray-900 text-white p-4 flex justify-between items-center w-full fixed z-50">
            <button id="adminMenuToggle" class="text-2xl">☰</button>
            <span class="font-bold">⚙️ Admin Panel</span>
        </div>

        <!-- SIDEBAR -->
        <aside id="adminSidebar"
               class="w-64 bg-gray-900 text-white p-5 space-y-3 fixed md:static inset-y-0 left-0 transform -translate-x-full md:translate-x-0 transition-transform duration-200 z-40">

            <h2 class="text-xl font-bold mb-6">⚙️ Admin Panel</h2>

            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="block hover:bg-gray-700 p-2 rounded">🏠 Dashboard</a>
                <a href="{{ route('admin.tasks.index') }}" class="block hover:bg-gray-700 p-2 rounded">☑️ Task Approval</a>
                <a href="{{ route('admin.users.index') }}" class="block hover:bg-gray-700 p-2 rounded">👥 Manage Users</a>
                <!-- <a href="{{ route('admin.characters.index') }}" class="block hover:bg-gray-700 p-2 rounded">🧙 Characters</a> -->
                <a href="{{ route('admin.shop.index') }}" class="block hover:bg-gray-700 p-2 rounded">🏪 Shop Items</a>
                <a href="{{ route('admin.items.index') }}" class="block hover:bg-gray-700 p-2 rounded">📦 Items</a>
                <a href="{{ route('admin.categories.index') }}" class="block hover:bg-gray-700 p-2 rounded">🗂 Categories</a>
                <a href="{{ route('admin.activity.index') }}" class="block hover:bg-gray-700 p-2 rounded">📜 Activity Logs</a>
                <!-- <a href="{{ route('admin.inventory.index') }}" class="block hover:bg-gray-700 p-2 rounded">🎒 Inventory Editor</a> -->
                <a href="{{ route('admin.leaderboard.index') }}" class="block hover:bg-gray-700 p-2 rounded">🏆 Leaderboard</a>
                <a href="{{ route('admin.forum.index') }}" class="block hover:bg-gray-700 p-2 rounded">💬 Forum</a>

            </nav>

            <form method="POST" action="{{ route('logout') }}" class="mt-10">
                @csrf
                <button class="bg-red-600 w-full py-2 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-6 md:ml-64 mt-16 md:mt-0">
            @yield('content')
        </main>
    </div>

    <script>
        document.getElementById("adminMenuToggle").onclick = () => {
            document.getElementById("adminSidebar").classList.toggle("-translate-x-full");
        };
    </script>

</body>
</html>
