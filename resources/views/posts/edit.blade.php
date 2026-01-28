@extends('layouts.app')

@section('content')
<h1>Edit Post</h1>
<form method="post" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div>
        <label>Title</label>
        <input name="title" value="{{ old('title', $post->title) }}" />
    </div>
    <div>
        <label>Featured Image</label>
        <input type="file" name="featured_image" accept="image/*" />
        @if($post->featured_image)
            <img src="/{{ $post->featured_image }}" width="150" />
        @endif
    </div>
    <div>
        <label>Content</label>
        <div id="quill-editor" style="height: 300px;"></div>
        <textarea name="content" id="content" style="display:none">{!! old('content', $post->content) !!}</textarea>
    </div>
    <button type="submit">Save</button>
</form>

@push('scripts')
<script>
  var quill = new Quill('#quill-editor', { theme: 'snow' });
  var old = document.getElementById('content').value;
  if (old) { quill.root.innerHTML = old; }
  document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('content').value = quill.root.innerHTML;
  });
</script>
@endpush

@endsection
