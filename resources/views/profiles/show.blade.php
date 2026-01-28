@extends('layouts.app')

@section('content')
<h1>{{ $profile->user->name ?? 'User' }}</h1>
@if($profile->avatar_path)
    <img src="/{{ $profile->avatar_path }}" alt="avatar" width="120" />
@endif
<p>{{ $profile->bio }}</p>

@auth
    @if(auth()->id() === $profile->user_id)
        <a href="{{ route('profiles.edit', $profile) }}">Edit Profile</a>
    @else
        <form method="post" action="/api/v1/profiles/{{ $profile->id }}/follow">
            @csrf
            <button type="submit">Follow / Unfollow</button>
        </form>
    @endif
@endauth

@endsection
