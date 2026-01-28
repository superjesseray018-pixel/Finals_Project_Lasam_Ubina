@extends('layouts.app')

@section('content')
<h1>Reset Password</h1>
@if($errors->any())<div style="color:red">{{ $errors->first() }}</div>@endif
<form method="post" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <div>
        <label>Email</label>
        <input name="email" value="{{ $email ?? old('email') }}" />
    </div>
    <div>
        <label>Password</label>
        <input name="password" type="password" />
    </div>
    <div>
        <label>Confirm Password</label>
        <input name="password_confirmation" type="password" />
    </div>
    <div>
        <button type="submit">Reset Password</button>
    </div>
</form>

@endsection
