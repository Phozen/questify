@extends('layouts.questify-redesign')

@section('content')

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">💬 FORUM</h1>
    <div class="h-1 w-32 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

<!-- Sort + Create Row -->
<div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-6">

    <!-- Sort Dropdown -->
    <form action="{{ route('forum.index') }}" method="GET" class="w-full sm:w-auto">
        <select name="sort" onchange="this.form.submit()"
            class="pixel-border-sm bg-white px-3 py-2 text-sm w-full sm:w-44 text-smooth">
            <option value="recent" {{ $sort === 'recent' ? 'selected' : '' }}>📅 Recent</option>
            <option value="trending" {{ $sort === 'trending' ? 'selected' : '' }}>🔥 Trending</option>
            <option value="active"   {{ $sort === 'active' ? 'selected' : '' }}>💬 Active</option>
        </select>
    </form>

    <!-- Create Post Button -->
    <a href="{{ route('forum.create') }}"
        class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-4 py-2 text-xs sm:text-sm">
        ➕ CREATE POST
    </a>

</div>

@if($posts->count() > 0)

    <div class="space-y-4">

        @foreach($posts as $post)
        <a href="{{ route('forum.show', $post->id) }}"
            class="pixel-border bg-white p-6 block transition
                @if($post->user->is_admin)
                    border-yellow-600
                @endif
            ">

            <!-- Title -->
            <h2 class="font-bold text-gray-800 text-base sm:text-lg mb-2 text-smooth line-clamp-1">
                {{ $post->title }}
            </h2>

            <!-- Meta Row -->
            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 text-smooth mb-2">

                <span class="flex items-center gap-1">
                    👤 {{ $post->user->name }}
                </span>

                @if($post->user->is_admin)
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded pixel-border-sm">
                        ⭐ Admin
                    </span>
                @endif

                <span>•</span>

                <span>
                    📅 {{ $post->created_at->diffForHumans() }}
                </span>
            </div>

            <!-- Body Preview -->
            <p class="text-sm text-gray-700 text-smooth mb-3 line-clamp-2">
                {{ $post->body }}
            </p>

            <!-- Stats -->
            <div class="flex items-center gap-4 text-xs text-gray-700 text-smooth">
                <span class="px-2 py-1 bg-red-100 text-red-700 rounded pixel-border-sm">❤️ {{ $post->likes_count }}</span>
                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded pixel-border-sm">💬 {{ $post->comments_count }}</span>
            </div>

        </a>
        @endforeach

    </div>

    <div class="mt-6">
        {{ $posts->withQueryString()->links() }}
    </div>

@else

    <div class="game-panel p-10 text-center">
        <div class="text-6xl mb-3 opacity-50">💬</div>
        <h2 class="text-xl text-yellow-600 mb-2">NO POSTS YET</h2>
        <p class="text-sm text-gray-700 text-smooth mb-4">Be the first to start a discussion!</p>
        <a href="{{ route('forum.create') }}" class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-4 py-2 text-xs">
            ➕ CREATE POST
        </a>
    </div>

@endif

@endsection
