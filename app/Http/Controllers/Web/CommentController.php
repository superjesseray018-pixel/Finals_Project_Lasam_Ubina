<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $this->middleware('auth');
        $data = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'content' => $data['content'],
        ]);

        return response()->json([
            'id' => $comment->id,
            'post_id' => $post->id,
            'content' => $comment->content,
            'author' => $comment->author->name ?? 'Someone',
            'created_at' => $comment->created_at->toDateTimeString(),
        ], 201);
    }
}
