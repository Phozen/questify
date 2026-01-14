<?php

namespace App\Http\Controllers;

use App\Models\ForumPost;
use App\Models\ForumLike;
use Illuminate\Support\Facades\Auth;

class ForumLikeController extends Controller
{
    public function toggle(ForumPost $post)
    {
        $existing = ForumLike::where('post_id', $post->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            $existing->delete();
            return redirect()->back()->with('success', 'Like removed');
        }

        ForumLike::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Post liked!');
    }
}
