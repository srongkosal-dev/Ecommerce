@extends('layouts.store')

@section('title', 'Create account')

@section('content')
    <div class="auth-wrap">
        @include('store.partials.auth-art')
        <div class="auth-form">
            <div class="auth-card">
                <h1>Create your account</h1>
                <p>It takes less than a minute.{{ $buying ? ' Then you can finish your order. Your bag is saved.' : '' }}</p>
                <form method="post" action="{{ route('register') }}">
                    @csrf
                    <label @class(['field', 'has-error' => $errors->has('name')])><span>Full name</span>
                        <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" autofocus>
                        @error('name')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label @class(['field', 'has-error' => $errors->has('email')])><span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                        @error('email')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label @class(['field', 'has-error' => $errors->has('phone')])><span>Phone <small>(optional, for delivery)</small></span>
                        <input type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" autocomplete="tel">
                        @error('phone')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <div class="form-grid">
                        <label @class(['field', 'has-error' => $errors->has('password')])><span>Password</span>
                            <input type="password" name="password" required minlength="8" autocomplete="new-password">
                            @error('password')<em class="field-error">{{ $message }}</em>@enderror
                        </label>
                        <label class="field"><span>Confirm password</span>
                            <input type="password" name="password_confirmation" required autocomplete="new-password">
                        </label>
                    </div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Create account</button>
                </form>
                <p class="auth-switch">Already a member? <a class="text-link" href="{{ route('login') }}">Sign in</a></p>
            </div>
        </div>
    </div>
@endsection
