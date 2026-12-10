@extends('layouts.app')

@section('title', 'Profile')
@section('main_class', 'cart-page page-width account-page')

@section('content')
    <header class="cart-page-heading">
        <p class="eyebrow">ACCOUNT SETTINGS</p>
        <h1>PROFILE</h1>
    </header>
    @include('account._nav')

    <div class="two-col">
        <form class="panel stack-form" method="post" action="{{ route('account.profile.update') }}">
            @csrf @method('PUT')
            <h2>Your details</h2>
            <label class="form-field"><span>Full name</span><input name="name" value="{{ old('name', $user->name) }}" required maxlength="120">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Email</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Phone</span><input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30"></label>
            <label class="form-field"><span>Default address</span><input name="address" value="{{ old('address', $user->address) }}" maxlength="255"></label>
            <label class="form-field"><span>City / Province</span><input name="city" value="{{ old('city', $user->city) }}" maxlength="100"></label>
            <button class="button button-red" type="submit">SAVE PROFILE</button>
        </form>
        <form class="panel stack-form" method="post" action="{{ route('account.password.update') }}">
            @csrf @method('PUT')
            <h2>Change password</h2>
            <label class="form-field"><span>Current password</span><input type="password" name="current_password" required autocomplete="current-password">@error('current_password')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>New password</span><input type="password" name="password" required minlength="8" autocomplete="new-password">@error('password')<em class="field-error">{{ $message }}</em>@enderror</label>
            <label class="form-field"><span>Confirm new password</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
            <button class="button button-dark" type="submit">UPDATE PASSWORD</button>
        </form>
    </div>
@endsection
