@extends('layouts.questify-redesign')

@section('content')

<div class="mb-4">
    <a href="{{ route('forum.index') }}" 
       class="pixel-btn bg-black hover:bg-gray-700 text-white px-4 py-2 text-xs inline-block">
        ← BACK TO FORUM
    </a>
</div>

<!-- Page Title -->
<div class="text-center mb-8">
    <h1 class="text-2xl sm:text-3xl text-yellow-400 mb-2 drop-shadow-lg">💬 POST DETAILS</h1>
    <div class="h-1 w-40 mx-auto bg-gradient-to-r from-transparent via-yellow-400 to-transparent"></div>
</div>

<div class="max-w-3xl mx-auto space-y-8">

    {{-- =========================
         MAIN POST PANEL
    ========================== --}}
    <div class="pixel-border bg-white p-6 @if($post->user->is_admin) border-yellow-600 bg-yellow-50 @endif">

        <!-- Post Title -->
        <h1 class="font-bold text-gray-800 text-lg sm:text-xl mb-3 text-smooth">
            {{ $post->title }}
        </h1>

        <!-- Meta -->
        <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 text-smooth mb-4">

            <span class="flex items-center gap-1">
                👤 {{ $post->user->name }}
            </span>

            @if($post->user->is_admin)
                <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded pixel-border-sm text-xs">
                    ⭐ Admin
                </span>
            @endif

            <span>•</span>

            <span>📅 {{ $post->created_at->diffForHumans() }}</span>

        </div>

        <!-- Body -->
        <p class="text-gray-800 text-sm sm:text-base text-smooth whitespace-pre-line mb-6">
            {{ $post->body }}
        </p>

        <!-- Like Row -->
        <div class="flex items-center gap-3">

            <form action="{{ route('forum.like', $post->id) }}" method="POST">
                @csrf
                <button type="submit"
                        class="pixel-btn px-4 py-2 text-xs bg-red-600 hover:bg-red-700 text-white">
                    {{ $userLiked ? '💔 UNLIKE' : '❤️ LIKE' }}
                </button>
            </form>

            <span class="text-xs text-gray-700 text-smooth">
                ❤️ {{ $post->likes->count() }} likes
            </span>

        </div>

    </div>


    {{-- =========================
         COMMENTS SECTION
    ========================== --}}
    <div>

        <h2 class="text-sm font-bold text-yellow-600 mb-3">💬 COMMENTS</h2>

        @if($post->comments->count() > 0)

            <div class="space-y-4 mb-6">
                @foreach($post->comments as $comment)
                <div class="game-panel p-4">
                    
                    <p class="text-gray-800 text-sm text-smooth">{{ $comment->comment }}</p>

                    <div class="flex flex-wrap gap-2 text-xs text-gray-500 text-smooth mt-2">
                        — {{ $comment->user->name }}
                        <span>•</span>
                        {{ $comment->created_at->diffForHumans() }}
                    </div>

                </div>
                @endforeach
            </div>

        @else
            <div class="game-panel p-6 text-center text-gray-600 text-sm text-smooth mb-6">
                No comments yet. Be the first!
            </div>
        @endif

    </div>


    {{-- =========================
         ADD COMMENT FORM
    ========================== --}}
    <div class="game-panel p-6">
        <form action="{{ route('forum.comment', $post->id) }}" method="POST" class="space-y-4">
            @csrf

            <textarea name="comment" rows="3" required
                      class="pixel-border-sm w-full px-3 py-2 text-sm bg-white text-smooth"
                      placeholder="Write a comment..."></textarea>

            <button type="submit"
                    class="pixel-btn bg-green-600 hover:bg-green-700 text-white px-6 py-2 text-xs">
                💬 COMMENT
            </button>
        </form>
    </div>

</div>

@endsection
