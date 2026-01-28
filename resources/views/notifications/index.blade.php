@extends('layouts.app')

@section('content')
<h1>Notifications</h1>
<ul>
@foreach($notifications as $n)
    <li style="background: {{ $n->read_at ? '#f8f8f8' : '#e6f7ff' }}; padding:8px; margin:6px 0;">
        <div>{{ $n->data['message'] ?? ucfirst($n->data['type']) }}</div>
        <div style="font-size:0.9em;color:#666">{{ $n->created_at->diffForHumans() }}</div>
        @if(!$n->read_at)
            <form method="post" action="{{ route('notifications.read', $n->id) }}">@csrf <button type="submit">Mark as read</button></form>
        @endif
    </li>
@endforeach
</ul>
@endsection
