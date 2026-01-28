<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show(Profile $profile)
    {
        return view('profiles.show', compact('profile'));
    }

    public function edit(Profile $profile)
    {
        $this->authorize('update', $profile->user);
        return view('profiles.edit', compact('profile'));
    }

    public function update(Request $request, Profile $profile)
    {
        $this->authorize('update', $profile->user);

        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'age' => 'nullable|integer|min:0|max:150',
            'bio' => 'nullable|string',
            'avatar' => 'nullable|image|max:4096',
            'social_links' => 'nullable|array',
        ]);

        // update user name if provided
        if (! empty($data['name'])) {
            $profile->user->update(['name' => $data['name']]);
        }

        // avatar upload
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('public/avatars');
            $avatarPath = str_replace('public/', 'storage/', $path);
            $profile->avatar_path = $avatarPath;
        }

        $profile->bio = $data['bio'] ?? $profile->bio;
        $profile->age = $data['age'] ?? $profile->age;
        $profile->social_links = $data['social_links'] ?? $profile->social_links;
        $profile->save();

        return redirect()->route('profiles.show', $profile)->with('status', 'Profile updated.');
    }

    public function destroy(Request $request, Profile $profile)
    {
        $this->authorize('delete', $profile->user);
        $user = $profile->user;

        Auth::logout();

        // delete avatar file if exists
        if ($profile->avatar_path) {
            $file = str_replace('storage/', 'public/', $profile->avatar_path);
            Storage::delete($file);
        }

        $profile->delete();
        $user->delete();

        return redirect('/')->with('status', 'Account deleted.');
    }
}
