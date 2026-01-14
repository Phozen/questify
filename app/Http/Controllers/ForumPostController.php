<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ForumPostController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'recent');

        $posts = ForumPost::with(['user'])
            ->withCount('likes')
            ->withCount('comments')
            ->when($sort === 'recent', function ($q) {
                $q->orderBy('created_at', 'desc');
            })
            ->when($sort === 'trending', function ($q) {
                $q->orderBy('likes_count', 'desc');
            })
            ->when($sort === 'active', function ($q) {
                $q->orderBy('comments_count', 'desc');
            })
            ->paginate(10);

        return view('forum.index', compact('posts', 'sort'));
    }

    public function create()
    {
        return view('forum.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'body' => 'required|string',
        ]);

        ForumPost::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'body' => $validated['body'],
        ]);

        return redirect()->route('forum.index')->with('success', 'Post created!');
    }

    public function show(ForumPost $post)
    {
        $post->load(['user', 'comments.user', 'likes']);

        $userLiked = $post->likes()->where('user_id', Auth::id())->exists();

        return view('forum.show', compact('post', 'userLiked'));
    }
}
