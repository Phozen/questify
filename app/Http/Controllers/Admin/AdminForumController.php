<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumPost;
use App\Models\ForumComment;
use Illuminate\Http\Request;

class AdminForumController extends Controller
{
    /**
     * Show all posts (same sorting options as user).
     */
    public function index(Request $request)
    {
        $sort = $request->query('sort', 'recent');

        $query = ForumPost::with('user')
            ->withCount(['likes', 'comments']);

        switch ($sort) {
            case 'trending':
                $query->orderBy('likes_count', 'DESC');
                break;

            case 'active':
                $query->orderBy('comments_count', 'DESC');
                break;

            default:
                $query->orderBy('created_at', 'DESC');
        }

        $posts = $query->paginate(15);
        
        return view('admin.forum.index', compact('posts', 'sort'));
    }

    /**
     * Show a single post with comments.
     */
    public function show($id)
    {
        $post = ForumPost::with(['user', 'comments.user'])
            ->withCount(['likes', 'comments'])
            ->findOrFail($id);

        return view('admin.forum.show', compact('post'));
    }

    /**
     * Delete a forum post.
     */
    public function deletePost($id)
    {
        $post = ForumPost::findOrFail($id);
        $post->comments()->delete();
        $post->likes()->delete();
        $post->delete();

        return redirect()
            ->route('admin.forum.index')
            ->with('success', 'Post deleted successfully.');
    }

    /**
     * Delete a comment.
     */
    public function deleteComment($id)
    {
        $comment = ForumComment::findOrFail($id);
        $comment->delete();

        return back()->with('success', 'Comment deleted successfully.');
    }

    public function create()
    {
        return view('admin.forum.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'required|string',
        ]);

        \App\Models\ForumPost::create([
            'user_id' => auth()->id(),  // admin ID
            'title'   => $validated['title'],
            'body'    => $validated['body'],
        ]);

        return redirect()->route('admin.forum.index')->with('success', 'Post created successfully.');
    }

}
