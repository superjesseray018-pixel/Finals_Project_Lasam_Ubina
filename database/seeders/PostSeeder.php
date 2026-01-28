<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Tag;

class PostSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        $tags = Tag::all();

        if ($users->isEmpty()) return;

        foreach ($users as $user) {
            $count = rand(1,5);
            Post::factory()->count($count)->create(['user_id' => $user->id])->each(function($post) use ($tags) {
                // attach 1-3 random tags
                $post->tags()->sync($tags->random(rand(1, min(3, $tags->count())))->pluck('id')->toArray());
                // create basic analytics
                \App\Models\PostAnalytics::create(['post_id' => $post->id, 'views' => rand(0,500), 'likes' => rand(0,200), 'comments' => rand(0,50)]);
            });
        }
    }
}
