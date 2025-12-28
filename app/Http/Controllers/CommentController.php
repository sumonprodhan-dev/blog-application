<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function storeComment(Request $request, $postId)
    {
        if (!auth()->check()) {
            return back()->with('error', 'Please login to post a comment.');
        }

        $request->validate([
            'comment' => 'required|min:3',
        ]);

        Comment::create([
            'post_id' => $postId,
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Comment posted successfully!');
    }
}
