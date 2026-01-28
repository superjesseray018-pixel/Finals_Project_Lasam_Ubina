@extends('layouts.app')

@section('content')
<h1>Reset Password</h1>
@if(session('status'))<div style="color:green">{{ session('status') }}</div>@endif
<form method="post" action="{{ route('password.email') }}">
    @csrf
    <div>
        <label>Email</label>
        <input name="email" value="{{ old('email') }}" />
    </div>
    <div>
        <button type="submit">Send Reset Link</button>
    </div>
</form>

@endsection
