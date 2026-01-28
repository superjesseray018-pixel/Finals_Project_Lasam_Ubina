<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['create','store','edit','update','destroy','toggleLike']);
    }
    public function index()
    {
        $posts = Post::with('author','tags')->latest()->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        // handle creation; validate, handle uploads, tags, schedule
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'featured_image' => 'nullable|image|max:4096',
            'images' => 'nullable|array',
            'images.*' => 'nullable|image|max:5120',
        ]);
        $data['user_id'] = $request->user()->id ?? null;
        // prefer `images[]` (multiple) but keep single featured_image for backward compatibility

        // require at least one image
        if (!$request->hasFile('images') && !$request->hasFile('featured_image')) {
            return back()->withErrors(['images' => 'Please upload at least one image.'])->withInput();
        }

        $uploadedImages = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $img) {
                if (!$img->isValid()) continue;
                $path = $img->store('public/featured');
                $path = str_replace('public/', 'storage/', $path);
                $uploadedImages[] = $path;
                if ($i === 0) $data['featured_image'] = $path;
            }
        } elseif ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('public/featured');
            $data['featured_image'] = str_replace('public/', 'storage/', $path);
        }

        $post = Post::create($data);

        // create post_images records
        $post = Post::create($data);

        // create post_images records
        foreach ($uploadedImages as $pos => $p) {
            $post->images()->create(['path' => $p, 'position' => $pos]);
        }

        return redirect()->route('feed');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->authorize('update', $post);
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('public/featured');
            $data['featured_image'] = str_replace('public/', 'storage/', $path);
        }

        $post->update($data);
        return redirect()->route('posts.show', $post);
    }

    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index');
    }

    public function toggleLike(Request $request, Post $post)
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $existing = $post->likes()->where('user_id', $user->id)->first();
        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            $post->likes()->create(['user_id' => $user->id, 'type' => 'like']);
            $liked = true;
        }
        return response()->json(['likes' => $post->likes()->count(), 'liked' => $liked]);
    }

    public function feed()
    {
        // placeholder feed showing recent posts from followed users
        $posts = Post::with('author')->latest()->paginate(20);
        return view('feed', compact('posts'));
    }
}
