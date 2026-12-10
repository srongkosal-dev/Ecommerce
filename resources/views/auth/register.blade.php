@extends('layouts.app')

@section('title', 'Create account')
@section('main_class', 'auth-page page-width')

@section('content')
    <div class="auth-card">
        <p class="eyebrow">JOIN THE GOAL CLUB</p>
        <h1>CREATE ACCOUNT</h1>
        <p class="muted">Track orders, save your wishlist and check out faster.</p>
        <form method="post" action="{{ route('register') }}" class="stack-form">
            @csrf
            <label class="form-field"><span>Full name</span>
                <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">
                @error('name')<em class="field-error">{{ $message }}</em>@enderror
            </label>
            <label class="form-field"><span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                @error('email')<em class="field-error">{{ $message }}</em>@enderror
            </label>
            <label class="form-field"><span>Phone (optional)</span>
                <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel">
            </label>
            <label class="form-field"><span>Password</span>
                <input type="password" name="password" required minlength="8" autocomplete="new-password">
                <small>At least 8 characters, with letters and numbers.</small>
                @error('password')<em class="field-error">{{ $message }}</em>@enderror
            </label>
            <label class="form-field"><span>Confirm password</span>
                <input type="password" name="password_confirmation" required autocomplete="new-password">
            </label>
            <button class="button button-red" type="submit">CREATE ACCOUNT</button>
        </form>
        <p class="auth-switch">Already a member? <a href="{{ route('login') }}">Sign in</a></p>
    </div>
@endsection
