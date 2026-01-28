<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->get('q');
        $query = Post::with('author','tags');

        if ($q) {
            $query->where(function($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")->orWhere('content', 'like', "%{$q}%");
            });
        }

        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }

        if ($tag = $request->get('tag')) {
            $query->whereHas('tags', function($t) use ($tag) { $t->where('slug', $tag); });
        }

        if ($author = $request->get('author')) {
            $query->whereHas('author', function($a) use ($author) { $a->where('id', $author); });
        }

        if ($date = $request->get('date')) {
            $query->whereDate('created_at', $date);
        }

        return response()->json($query->paginate(20));
    }
}
