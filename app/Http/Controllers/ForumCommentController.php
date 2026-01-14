<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumCommentController extends Controller
{
    public function store(Request $request, ForumPost $post)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        ForumComment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return redirect()->back()->with('success', 'Comment added!');
    }
}
