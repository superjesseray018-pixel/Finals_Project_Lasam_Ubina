<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\TrendingService;

class TrendingController extends Controller
{
    protected $trending;

    public function __construct(TrendingService $trending)
    {
        $this->trending = $trending;
    }

    public function index(Request $request)
    {
        $limit = (int) $request->get('limit', 10);
        $posts = $this->trending->top($limit);
        return response()->json($posts);
    }
}
