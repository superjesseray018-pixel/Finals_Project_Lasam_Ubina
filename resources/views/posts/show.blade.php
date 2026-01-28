@extends('layouts.app')

@section('content')
<article>
    <h1>{{ $post->title }}</h1>
    <p>By {{ $post->author->name ?? 'Unknown' }}</p>
        @php $images = $post->images; @endphp
        @if($images->count())
            <div class="post-gallery">
                <div class="post-main">
                    <img id="main-img" src="/{{ $images->first()->path }}" alt="main" />
                </div>
                <div class="post-thumbs">
                    @foreach($images as $img)
                        <button class="thumb-btn"><img src="/{{ $img->path }}" alt="thumb" /></button>
                    @endforeach
                </div>
            </div>
        @elseif($post->featured_image)
                <img src="/{{ $post->featured_image }}" alt="featured" style="max-width:100%;height:auto;border-radius:10px;" />
        @endif
    <div class="post-content">
        {!! $post->content !!}
    </div>

    @auth
        @if(auth()->id() === $post->user_id)
            <a href="{{ route('posts.edit', $post) }}">Edit</a>
            <form method="post" action="{{ route('posts.destroy', $post) }}" style="display:inline">@csrf @method('DELETE')<button type="submit">Delete</button></form>
        @endif
    @endauth
</article>

@endsection

@push('styles')
<style>
.post-gallery{display:flex;flex-direction:column;gap:10px}
.post-main img{width:100%;height:auto;border-radius:12px;object-fit:cover}
.post-thumbs{display:flex;gap:8px;overflow:auto}
.post-thumbs img{width:84px;height:84px;object-fit:cover;border-radius:8px;border:2px solid rgba(11,58,40,.04)}
.thumb-btn{background:transparent;border:none;padding:0;cursor:pointer}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const main = document.getElementById('main-img');
    document.querySelectorAll('.thumb-btn').forEach(btn=>{
        btn.addEventListener('click', function(){
            const img = this.querySelector('img');
            if(img && main) main.src = img.src;
        });
    });
});
</script>
@endpush

@include('partials.gallery-modal')
@push('scripts')
<script src="/js/gallery.js"></script>
@endpush
