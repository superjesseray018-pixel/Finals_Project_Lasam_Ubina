@extends('layouts.app')

@section('content')
<h1>Edit Profile</h1>
@if(session('status'))<div style="color:green">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('profiles.update', $profile) }}" enctype="multipart/form-data">
    @csrf
    <div>
        <label>Name</label>
        <input name="name" value="{{ old('name', $profile->user->name) }}" />
    </div>
    <div>
        <label>Age</label>
        <input name="age" type="number" value="{{ old('age', $profile->age) }}" />
    </div>
    <div>
        <label>Bio</label>
        <textarea name="bio">{{ old('bio', $profile->bio) }}</textarea>
    </div>
    <div>
        <label>Avatar</label>
        <input type="file" name="avatar" />
        @if($profile->avatar_path)
            <div><img src="/{{ $profile->avatar_path }}" alt="avatar" width="80" /></div>
        @endif
    </div>
    <div>
        <label>Social Links (JSON)</label>
        <textarea name="social_links">{{ old('social_links', json_encode($profile->social_links)) }}</textarea>
    </div>
    <div>
        <label>Email</label>
        <input name="email" value="{{ old('email', $profile->user->email) }}" readonly />
    </div>
    <div>
        <button type="submit">Save</button>
    </div>
</form>

<form method="post" action="{{ route('profiles.destroy', $profile) }}" onsubmit="return confirm('Delete your account? This cannot be undone.')">
    @csrf
    <button type="submit" style="color:red">Delete Account</button>
</form>
@endsection
