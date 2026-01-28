<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Social Blog</title>
    <link rel="stylesheet" href="/css/app.css">
    <!-- Quill editor -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <nav>
        <a href="/">Home</a> | <a href="/feed">Feed</a> | <a href="/posts">Posts</a>
        @auth
            | <span>Hi, {{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}" style="display:inline">@csrf <button type="submit">Logout</button></form>
        @else
            | <a href="{{ route('login') }}">Login</a> | <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
    <main>
        @yield('content')
    </main>

    <script src="/js/app.js"></script>
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    @stack('scripts')

    {{-- site-wide gallery modal --}}
    @include('partials.gallery-modal')
</body>
</html>
