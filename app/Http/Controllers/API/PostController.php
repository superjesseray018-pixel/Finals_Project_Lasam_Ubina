<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function index(Request $request)
    {
        // Basic listing with eager-loaded relations; add filters later
        $posts = Post::with('author','tags')->latest()->paginate(20);
        return response()->json($posts);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'status' => 'in:draft,published,scheduled',
            'scheduled_at' => 'nullable|date',
        ]);
        $data['user_id'] = $request->user()->id ?? null;
        $post = Post::create($data);

        return response()->json($post, 201);
    }

    public function show(Post $post)
    {
        return response()->json($post->load('author','tags','comments'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        $data = $request->only(['title','content','status','scheduled_at']);
        $post->update($data);
        return response()->json($post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return response()->json(null, 204);
    }

    public function like(Request $request, Post $post)
    {
        // Toggle like: simple implementation
        $user = $request->user();
        if (!$user) return response()->json(['message'=>'Unauthorized'],401);

        $exists = $post->likes()->where('user_id',$user->id)->exists();
        if ($exists) {
            $post->likes()->where('user_id',$user->id)->delete();
            return response()->json(['liked'=>false]);
        }
        $post->likes()->create(['user_id'=>$user->id]);

        // notify author about like
        try {
            $author = $post->author;
            if ($author && $author->id !== $user->id) {
                $author->notify(new \App\Notifications\NewLikeNotification($post, $user->id));
            }
        } catch (\Exception $e) {}

        return response()->json(['liked'=>true]);
    }
}
