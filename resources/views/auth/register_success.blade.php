@extends('layouts.app')

@section('content')
<h1>Account created</h1>
<p>Your account was successfully created. Check your email to verify and <a href="{{ route('login') }}">log in</a>.</p>

@endsection
