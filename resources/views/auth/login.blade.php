@extends('layouts.app')

@section('title', 'Sign in')
@section('main_class', 'auth-page page-width')

@section('content')
    <div class="auth-card">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>SIGN IN</h1>
        <form method="post" action="{{ route('login') }}" class="stack-form">
            @csrf
            <label class="form-field"><span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                @error('email')<em class="field-error">{{ $message }}</em>@enderror
            </label>
            <label class="form-field"><span>Password</span>
                <input type="password" name="password" required autocomplete="current-password">
            </label>
            <label class="filter-check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button class="button button-red" type="submit">SIGN IN</button>
        </form>
        <p class="auth-switch">New to Khmer Spot Shop? <a href="{{ route('register') }}">Create an account</a></p>
    </div>
@endsection
