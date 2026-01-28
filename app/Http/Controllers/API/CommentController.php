<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\Post;
use App\Notifications\NewCommentNotification;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $data = $request->validate([
            'content' => 'required|string',
            'parent_id' => 'nullable|exists:comments,id',
        ]);
        $data['user_id'] = $request->user()->id ?? null;
        $data['post_id'] = $post->id;
        $comment = Comment::create($data);
        // Notify post author
        try {
            $author = $post->author;
            if ($author && $author->id !== $comment->user_id) {
                $author->notify(new NewCommentNotification($comment));
            }
        } catch (\Exception $e) {
            // ignore notification failures in scaffold
        }
        return response()->json($comment,201);
    }
}
