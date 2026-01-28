@extends('layouts.app')

@section('content')
<div class="container">
    <aside class="left-card">
        <div class="profile-small">
            <img src="/{{ optional($user->profile)->avatar_path ?? 'storage/avatars/default.svg' }}" alt="avatar">
            <div>
                <div style="font-weight:700">{{ $user->name }}</div>
                <div class="muted">@if(optional($user->profile)->bio){{ Str::limit(optional($user->profile)->bio, 60) }}@else Add a bio @endif</div>
                <div style="margin-top:8px"><a class="create-btn" href="/posts/create">Create Post</a></div>
            </div>
        </div>

        <hr style="margin:14px 0">
        <div class="muted">Suggestions</div>
        <ul style="list-style:none;padding:0;margin:8px 0">
            @foreach($stories->take(4) as $s)
                <li style="margin:8px 0"><a href="{{ route('profiles.show', $s->profile ?? $s) }}">{{ $s->name }}</a></li>
            @endforeach
        </ul>
    </aside>

    <section>
        <div class="stories" aria-hidden="false">
            @foreach($stories as $story)
                <div class="story">
                    <img src="/{{ optional($story->profile)->avatar_path ?? 'storage/avatars/default.svg' }}" alt="{{ $story->name }}">
                    <div class="muted">{{ Str::limit($story->name, 12) }}</div>
                </div>
            @endforeach
        </div>

        <div style="height:16px"></div>

        <div class="feed">
            @foreach($posts as $post)
                <article class="post-card">
                    <div class="post-card post-card-inner post-card">
                        <div class="post-card post-media">
                            @if($post->featured_image)
                                <img src="/{{ $post->featured_image }}" alt="{{ $post->title }}">
                            @else
                                <div class="muted">No image</div>
                            @endif
                        </div>
                        <div class="post-body">
                            <div class="post-meta">
                                <img src="/{{ optional($post->author->profile)->avatar_path ?? 'storage/avatars/default.svg' }}" alt="{{ $post->author->name }}">
                                <div>
                                    <div style="font-weight:600">{{ $post->author->name }}</div>
                                    <div class="muted">{{ $post->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="post-title">{{ Str::limit($post->title, 80) }}</div>
                            <div class="muted">{{ Str::limit(strip_tags($post->content), 120) }}</div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>

@endsection
