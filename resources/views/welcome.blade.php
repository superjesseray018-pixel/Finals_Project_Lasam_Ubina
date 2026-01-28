@extends('layouts.app')

@section('content')
<div class="container">
    @guest
    <aside class="left-card">
        <div style="text-align:center;margin-bottom:12px">
            <h2>Social Blog</h2>
            <p class="muted">Share stories, follow creators, and discover posts.</p>
            <div style="margin-top:10px">
                <a class="create-btn" href="{{ route('register') }}">Get Started</a>
                <a style="margin-left:8px" href="{{ route('login') }}">Log in</a>
            </div>
        </div>

        <hr style="margin:14px 0">
        <div class="muted">Why Social Blog?</div>
        <ul style="list-style:none;padding:0;margin:8px 0">
            <li>Beautiful posts with rich editor</li>
            <li>Follow others and get updates</li>
            <li>Notifications and likes</li>
        </ul>
    </aside>
    @endguest

    <section>
        @guest
            <div class="stories">
                @foreach(App\Models\User::limit(6)->get() as $story)
                    <div class="story">
                        <img src="/{{ $story->profile->avatar_path ?? 'storage/avatars/default.svg' }}" alt="{{ $story->name }}">
                        <div class="muted">{{ Str::limit($story->name, 12) }}</div>
                    </div>
                @endforeach
            </div>
            <div style="height:16px"></div>
            <div class="muted">Create an account to start posting and following creators.</div>
        @else
            {{-- Authenticated users are redirected to the post composer by the controller; this is a fallback. --}}
            <div style="text-align:center;padding:40px">
                <a class="create-btn" href="{{ route('posts.create') }}">Create a New Post</a>
            </div>
        @endguest
    </section>
</div>

@endsection
