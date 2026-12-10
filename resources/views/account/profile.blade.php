@extends('layouts.store')

@section('title', 'Profile')

@section('content')
    <div class="container">
        @include('store.partials.breadcrumb', ['items' => ['My account' => route('account.index'), 'Profile' => null]])
        <div class="account-layout">
            @include('account._nav')
            <div>
                <header class="account-hello"><h1>Profile</h1><p>Your saved details fill in checkout for you.</p></header>
                <div style="display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); align-items: start">
                    <form class="panel" method="post" action="{{ route('account.profile.update') }}">
                        @csrf @method('PUT')
                        <h2>Your details</h2>
                        <label class="field"><span>Full name</span><input name="name" value="{{ old('name', $user->name) }}" required maxlength="120">@error('name')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="field"><span>Phone</span><input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30"></label>
                        <label class="field"><span>Default address</span><input name="address" value="{{ old('address', $user->address) }}" maxlength="255"></label>
                        <label class="field"><span>City / Province</span><input name="city" value="{{ old('city', $user->city) }}" maxlength="100"></label>
                        <button class="btn btn-primary" type="submit">Save profile</button>
                    </form>
                    <form class="panel" method="post" action="{{ route('account.password.update') }}">
                        @csrf @method('PUT')
                        <h2>Change password</h2>
                        <label class="field"><span>Current password</span><input type="password" name="current_password" required autocomplete="current-password">@error('current_password')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="field"><span>New password</span><input type="password" name="password" required minlength="8" autocomplete="new-password">@error('password')<em class="field-error">{{ $message }}</em>@enderror</label>
                        <label class="field"><span>Confirm new password</span><input type="password" name="password_confirmation" required autocomplete="new-password"></label>
                        <button class="btn btn-outline" type="submit">Update password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
