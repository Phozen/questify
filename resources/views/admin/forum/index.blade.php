@extends('admin.layouts.admin')

@section('content')
<h1 class="text-3xl font-bold mb-6">💬 Forum Posts</h1>

<form method="GET" class="mb-4">
    <select name="sort" class="border rounded p-2" onchange="this.form.submit()">
        <option value="recent" {{ $sort === 'recent' ? 'selected' : '' }}>📅 Recent</option>
        <option value="trending" {{ $sort === 'trending' ? 'selected' : '' }}>🔥 Trending</option>
        <option value="active" {{ $sort === 'active' ? 'selected' : '' }}>💬 Active</option>
    </select>
</form>

<div class="mb-4">
    <a href="{{ route('admin.forum.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded inline-block">
       ➕ Create Post
    </a>
</div>


@if($posts->count())
<table class="w-full text-left bg-white shadow rounded overflow-hidden">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-3">Title</th>
            <th class="p-3">Author</th>
            <th class="p-3">Likes</th>
            <th class="p-3">Comments</th>
            <th class="p-3">Posted</th>
            <th class="p-3">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
        <tr class="border-b">
            <td class="p-3">{{ $post->title }}</td>
            <td class="p-3">
                {{ $post->user->name }}
                @if($post->user->is_admin)
                    <span class="text-yellow-600 font-semibold">⭐ Admin</span>
                @endif
            </td>
            <td class="p-3">❤️ {{ $post->likes_count }}</td>
            <td class="p-3">💬 {{ $post->comments_count }}</td>
            <td class="p-3">{{ $post->created_at->diffForHumans() }}</td>
            <td class="p-3">
                <a href="{{ route('admin.forum.show', $post->id) }}" class="text-blue-600 hover:underline">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $posts->links() }}
</div>

@else
<p class="text-gray-500 mt-4">No forum posts found.</p>
@endif
@endsection
