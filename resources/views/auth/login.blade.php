@extends('layouts.store')

@section('title', 'Sign in')

@section('content')
    <div class="auth-wrap">
        @include('store.partials.auth-art')
        <div class="auth-form">
            <div class="auth-card">
                <h1>{{ $buying ? 'Sign in to buy' : 'Welcome back' }}</h1>
                <p>{{ $buying ? 'You need an account to place an order. Your bag is saved.' : 'Sign in to buy and track your orders.' }}</p>
                <form method="post" action="{{ route('login') }}">
                    @csrf
                    <label @class(['field', 'has-error' => $errors->has('email')])><span>Email</span>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                        @error('email')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label class="field"><span>Password</span>
                        <span class="password-field">
                            <input type="password" name="password" required autocomplete="current-password" style="width: 100%">
                            <button type="button" data-password-toggle>Show</button>
                        </span>
                    </label>
                    <label class="check" style="margin-bottom: 20px"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Sign in</button>
                </form>
                <p class="auth-switch">New to {{ setting('store_name') }}? <a class="text-link" href="{{ route('register') }}">Create an account</a></p>
                @if (app()->isLocal())
                    <p class="demo-box"><strong>Demo accounts</strong> (local only): admin@spotshop.test or customer@spotshop.test, password <code>password</code>.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
