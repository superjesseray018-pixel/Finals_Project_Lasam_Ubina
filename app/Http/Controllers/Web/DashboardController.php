<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    public function landing()
    {
        if (auth()->check()) {
            return redirect()->route('posts.create');
        }
        return view('welcome');
    }

    public function home(Request $request)
    {
        $user = $request->user();
        // recent users as "stories"
        $stories = User::whereNotNull('name')->orderBy('created_at','desc')->limit(8)->get();
        // feed posts with author
        $posts = Post::with('author')->orderBy('created_at','desc')->limit(12)->get();

        return view('dashboard.auth', compact('user','stories','posts'));
    }

    public function registered()
    {
        return view('auth.register_success');
    }
}
