@extends('layouts.app')

@section('content')
<div class="container">
    <section style="grid-column:1/-1">
        <div class="stories">
            @foreach(App\Models\User::limit(8)->get() as $story)
                <div class="story">
                    <img src="/{{ $story->profile->avatar_path ?? 'storage/avatars/default.svg' }}" alt="{{ $story->name }}">
                    <div class="muted">{{ Str::limit($story->name, 12) }}</div>
                </div>
            @endforeach
        </div>

        <div style="height:18px"></div>

        <div class="feed modern-feed">
            @foreach($posts as $post)
                @php $firstImage = $post->images->first(); $imageCount = $post->images->count(); @endphp
                <article class="post-card modern-post" data-post-id="{{ $post->id }}">
                    {{-- attach post id for JS actions --}}
                    @if(isset($post->id))
                        <script type="application/json" id="post-meta-{{ $post->id }}">{"id":{{ $post->id }}}</script>
                    @endif
                    <header class="post-header">
                        <div style="display:flex;align-items:center;gap:12px">
                            <img class="avatar" src="/{{ $post->author->profile->avatar_path ?? 'storage/avatars/default.svg' }}" alt="{{ $post->author->name }}">
                            <div>
                                <div class="author-name">{{ $post->author->name }}</div>
                                <div class="muted small">{{ $post->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('profiles.show', $post->author->profile ?? $post->author) }}" class="muted">View</a>
                        </div>
                    </header>

                    @php $imagesJson = $post->images->pluck('path')->map(fn($p) => '/'.$p)->values()->toArray(); @endphp
                    <div class="post-media modern-media" data-images='@json($imagesJson)'>
                        @if($firstImage)
                            <img src="/{{ $firstImage->path }}" alt="{{ $post->title }}">
                            @if($imageCount > 1)
                                <div class="image-count">{{ $imageCount }} <span>+</span></div>
                            @endif
                        @elseif($post->featured_image)
                            <img src="/{{ $post->featured_image }}" alt="{{ $post->title }}">
                        @else
                            <img src="/storage/featured_placeholder.svg" alt="placeholder">
                        @endif
                        @if($imageCount > 1)
                            <button class="carousel-prev" aria-label="Previous">‹</button>
                            <button class="carousel-next" aria-label="Next">›</button>
                        @endif
                    </div>

                    <div class="post-body modern-body">
                        <div class="post-actions">
                            <div class="left-actions">
                                <button class="icon-btn like-btn" title="Like post"> 
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 21s-7-4.35-9.5-7.04C-1.1 9.97 4 4 12 8c8-4 13.1 1.97 9.5 5.96C19 16.65 12 21 12 21z" stroke="#0b3b28" stroke-width="1" fill="rgba(198,156,46,0.06)"/></svg>
                                </button>
                                <a class="icon-btn muted" href="{{ route('posts.show', $post) }}">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 15v4a1 1 0 0 1-1 1H6l-4-4V6a1 1 0 0 1 1-1h4" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </a>
                                <button class="icon-btn muted">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 12h16M4 6h16M4 18h10" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </button>
                            </div>
                            <div class="right-actions">
                                <button class="icon-btn muted">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z" stroke="#0b3b28" stroke-width="1.2"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="likes-count muted">{{ $post->likes()->count() }} likes</div>
                        <div class="post-title"><a href="{{ route('posts.show', $post) }}">{{ Str::limit($post->title,120) }}</a></div>
                        <div class="post-excerpt muted">{{ Str::limit(strip_tags($post->content),160) }}</div>

                        {{-- comments preview (show up to 2) --}}
                        <div class="comments-preview">
                            @foreach($post->comments()->latest()->take(2)->get()->reverse() as $comment)
                                <div class="comment-row"><strong>{{ $comment->author->name ?? 'Someone' }}</strong> <span class="muted">{{ Str::limit($comment->content, 120) }}</span></div>
                            @endforeach
                            @if($post->comments()->count() > 2)
                                <div class="muted small">View all {{ $post->comments()->count() }} comments</div>
                            @endif
                        </div>

                        {{-- quick comment input (optimistic, client-side) --}}
                        <div class="quick-comment">
                            @auth
                                <input class="quick-input" placeholder="Add a comment..." data-post-id="{{ $post->id }}">
                                <button class="quick-send muted" data-post-id="{{ $post->id }}">Post</button>
                            @else
                                <a href="{{ route('login') }}" class="muted">Log in to comment</a>
                            @endauth
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top:18px">{{ $posts->links('pagination::simple-default') }}</div>
    </section>
</div>

@push('scripts')
<script src="/js/feed-actions.js"></script>
<script src="/js/gallery.js"></script>
@endpush

@endsection
