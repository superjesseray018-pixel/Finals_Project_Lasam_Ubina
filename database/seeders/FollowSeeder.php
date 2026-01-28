<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Follow;
use App\Models\User;

class FollowSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();
        if ($users->count() < 2) return;

        foreach ($users as $user) {
            $others = $users->where('id','!=',$user->id)->random(rand(0,3));
            foreach ($others as $o) {
                Follow::firstOrCreate(['follower_id'=>$user->id,'followed_id'=>$o->id]);
            }
        }
    }
}
