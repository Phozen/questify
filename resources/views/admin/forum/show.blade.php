@extends('admin.layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-6 rounded shadow mb-6 {{ $post->user->is_admin ? 'border border-yellow-400 bg-yellow-50' : '' }}">
        <h1 class="text-2xl font-bold mb-2">{{ $post->title }}</h1>
        <p class="text-gray-600 text-sm mb-4">
            By {{ $post->user->name }}
            @if($post->user->is_admin)
                <span class="text-yellow-600 font-semibold">⭐ Admin</span>
            @endif
            • {{ $post->created_at->diffForHumans() }}
        </p>
        <p class="text-gray-800 mb-4 whitespace-pre-line">{{ $post->body }}</p>

        <p class="text-sm text-gray-600 mb-4">❤️ {{ $post->likes_count }} likes</p>

        <form action="{{ route('admin.forum.delete', $post->id) }}" method="POST"
              onsubmit="return confirm('Delete this post?');">
            @csrf
            @method('DELETE')
            <button class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                Delete Post
            </button>
        </form>
    </div>

    <h2 class="text-xl font-semibold mb-3">Comments</h2>

    @foreach($post->comments as $comment)
    <div class="bg-white p-4 rounded shadow mb-3">
        <p>{{ $comment->comment }}</p>
        <p class="text-gray-500 text-sm mt-2">
            — {{ $comment->user->name }}, {{ $comment->created_at->diffForHumans() }}
        </p>

        <form action="{{ route('admin.forum.comment.delete', $comment->id) }}" method="POST"
              onsubmit="return confirm('Delete this comment?');">
            @csrf
            @method('DELETE')
            <button class="text-red-600 hover:underline text-sm mt-2">Delete</button>
        </form>
    </div>
    @endforeach

</div>
@endsection
