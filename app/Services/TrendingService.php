<?php

namespace App\Services;

use App\Models\Post;

class TrendingService
{
    /**
     * Return top N trending posts using a simple score.
     * Score = views * 0.6 + likes * 2 + comments * 1.5
     */
    public function top(int $limit = 10)
    {
        // Join analytics and aggregate a score
        return Post::with('author','tags')
            ->leftJoin('post_analytics', 'posts.id', '=', 'post_analytics.post_id')
            ->selectRaw('posts.*, COALESCE(post_analytics.views,0) * 0.6 + COALESCE(post_analytics.likes,0) * 2 + COALESCE(post_analytics.comments,0) * 1.5 as trending_score')
            ->orderByDesc('trending_score')
            ->limit($limit)
            ->get();
    }
}
