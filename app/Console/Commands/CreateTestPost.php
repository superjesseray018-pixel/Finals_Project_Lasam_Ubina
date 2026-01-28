<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Post;

class CreateTestPost extends Command
{
    protected $signature = 'create:test-post';
    protected $description = 'Create a test user and a sample post with an image for local testing.';

    public function handle()
    {
        $email = 'tester@example.com';
        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => 'Test User', 'password' => Hash::make('password')]
        );

        // ensure storage public/featured exists
        $publicFeatured = public_path('storage/featured');
        if (!is_dir($publicFeatured)) {
            @mkdir($publicFeatured, 0755, true);
        }

        // copy placeholder to storage path
        $src = public_path('storage/featured_placeholder.svg');
        $dest = storage_path('app/public/featured/test-placeholder.svg');
        if (file_exists($src)) {
            copy($src, $dest);
        } else {
            // fallback to avatar default
            $src = public_path('storage/avatars/default.svg');
            copy($src, $dest);
        }

        $storePath = 'storage/featured/test-placeholder.svg';

        $post = Post::create([
            'user_id' => $user->id,
            'title' => 'Test Post from CLI',
            'content' => '<p>This is a sample post created by the test command.</p>',
            'featured_image' => $storePath,
            'status' => 'published'
        ]);

        $post->images()->create(['path' => $storePath, 'position' => 0]);

        $this->info('Created test user: '.$email.' (password: password) and post id: '.$post->id);
        return 0;
    }
}
