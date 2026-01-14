@extends('admin.layouts.admin')

@section('content')

<h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

<p class="text-gray-600 mb-4">
    Welcome, {{ Auth::user()->name }}. Manage the Questify system from here.
</p>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <a href="{{ route('admin.tasks.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">☑️ Task Approval</h2>
        <p>View, approve and reject tasks.</p>
    </a>


    <a href="{{ route('admin.users.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">👥 Manage Users</h2>
        <p>View, edit and delete users. Assign admin role.</p>
    </a>

    <a href="{{ route('admin.shop.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">🏪 Shop Items</h2>
        <p>Manage shop pricing and availability.</p>
    </a>

    <a href="{{ route('admin.items.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">📦 Items</h2>
        <p>Create & edit potions, cosmetics, etc.</p>
    </a>

    <a href="{{ route('admin.categories.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">🗂 Categories</h2>
        <p>Manage Habit / Daily / To-Do categories.</p>
    </a>

    <a href="{{ route('admin.activity.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">📜 Activity Logs</h2>
        <p>View all rewards & penalties together.</p>
    </a>

    <a href="{{ route('admin.leaderboard.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">🏆 Leaderboard</h2>
        <p>View user rankings.</p>
    </a>

    <a href="{{ route('admin.forum.index') }}" class="p-5 bg-white shadow rounded hover:bg-gray-50">
        <h2 class="text-xl font-semibold mb-2">💬 Forum</h2>
        <p>Create, view, & delete forum posts.</p>
    </a>


</div>

@endsection
