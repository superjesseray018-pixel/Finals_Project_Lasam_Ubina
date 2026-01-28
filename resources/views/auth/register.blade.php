@extends('layouts.app')

@section('content')
<div style="max-width:420px;margin:24px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 6px 20px rgba(2,6,23,.08)">
    <h2>Create account</h2>
    @if($errors->any())
        <div style="color:#b91c1c;margin-bottom:8px">
            {{ $errors->first() }}
        </div>
    @endif
    <form method="post" action="{{ route('register') }}">
        @csrf
        <div style="margin-bottom:8px">
            <label>Name</label>
            <input name="name" value="{{ old('name') }}" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:8px">
            <label>Email</label>
            <input name="email" value="{{ old('email') }}" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:8px">
            <label>Password</label>
            <input name="password" type="password" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="margin-bottom:12px">
            <label>Confirm Password</label>
            <input name="password_confirmation" type="password" style="width:100%;padding:8px;border:1px solid #e6eef6;border-radius:6px" />
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center">
            <button type="submit" class="create-btn">Register</button>
            <a href="{{ route('login') }}">Already have an account?</a>
        </div>
    </form>
</div>
@endsection
