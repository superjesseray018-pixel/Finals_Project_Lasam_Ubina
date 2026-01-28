<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function show(Profile $profile)
    {
        return response()->json($profile->load('user'));
    }

    public function follow(Request $request, Profile $profile)
    {
        $user = $request->user();
        if (!$user) return response()->json(['message'=>'Unauthorized'],401);

        // basic follow toggle
        $follower = $user->id;
        $followed = $profile->user_id;
        if ($follower == $followed) return response()->json(['message'=>'Cannot follow yourself'],400);

        $exists = \App\Models\Follow::where(['follower_id'=>$follower,'followed_id'=>$followed])->exists();
        if ($exists) {
            \App\Models\Follow::where(['follower_id'=>$follower,'followed_id'=>$followed])->delete();
            return response()->json(['following'=>false]);
        }
        \App\Models\Follow::create(['follower_id'=>$follower,'followed_id'=>$followed]);
        // notify the followed user
        try {
            $followedUser = $profile->user;
            if ($followedUser && $followedUser->id !== $user->id) {
                $followedUser->notify(new \App\Notifications\NewFollowNotification($user->id));
            }
        } catch (\Exception $e) {}
        return response()->json(['following'=>true]);
    }
}
