@extends('layouts.app')

@section('content')
<h1>Posts</h1>
@foreach($posts as $post)
    <article>
        <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
        <p>By {{ $post->author->name ?? 'Unknown' }}</p>
    </article>
@endforeach

{{ $posts->links() }}
@endsection
