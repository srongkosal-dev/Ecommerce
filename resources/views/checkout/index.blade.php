@extends('layouts.app')

@section('title', 'Checkout')
@section('main_class', 'cart-page page-width')

@section('content')
    @include('partials.breadcrumb', ['items' => ['Your bag' => route('cart.index'), 'Checkout' => null]])
    <header class="cart-page-heading">
        <p class="eyebrow">ALMOST THERE</p>
        <h1>CHECKOUT</h1>
        @guest
            <p>Have an account? <a href="{{ route('login') }}">Sign in</a> for faster checkout and order tracking, or continue as a guest.</p>
        @endguest
    </header>

    @if ($errors->any() && ! $errors->has('cart'))
        <div class="form-errors" role="alert">
            <strong>Please check the highlighted fields.</strong>
        </div>
    @endif

    <form class="checkout-layout" method="post" action="{{ route('checkout.store') }}" data-checkout
          data-subtotal="{{ $totals['subtotal'] }}" data-discount="{{ $totals['discount'] }}"
          data-free-over="{{ \App\Models\Order::FREE_SHIPPING_OVER }}">
        @csrf
        <div class="checkout-main">
            <fieldset class="checkout-panel">
                <legend><span>1</span> Contact</legend>
                <div class="form-grid">
                    <label class="form-field form-span-2"><span>Full name</span>
                        <input name="name" required maxlength="120" autocomplete="name" value="{{ old('name', $user?->name) }}">
                        @error('name')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label class="form-field"><span>Email</span>
                        <input type="email" name="email" required maxlength="160" autocomplete="email" value="{{ old('email', $user?->email) }}">
                        @error('email')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label class="form-field"><span>Phone</span>
                        <input type="tel" name="phone" required maxlength="30" autocomplete="tel" placeholder="012 345 678" value="{{ old('phone', $user?->phone) }}">
                        @error('phone')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                </div>
            </fieldset>

            <fieldset class="checkout-panel">
                <legend><span>2</span> Delivery</legend>
                <div class="form-grid">
                    <label class="form-field form-span-2"><span>Address</span>
                        <input name="address" required maxlength="255" autocomplete="street-address" placeholder="House no., street, sangkat, khan" value="{{ old('address', $user?->address) }}">
                        @error('address')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                    <label class="form-field"><span>City / Province</span>
                        <input name="city" required maxlength="100" autocomplete="address-level2" value="{{ old('city', $user?->city) }}">
                        @error('city')<em class="field-error">{{ $message }}</em>@enderror
                    </label>
                </div>
                <div class="choice-list">
                    @foreach (\App\Models\Order::SHIPPING_ZONES as $value => $z)
                        <label class="choice">
                            <input type="radio" name="shipping_zone" value="{{ $value }}" data-fee="{{ $z['fee'] }}" @checked($zone === $value) required>
                            <span><strong>{{ $z['label'] }}</strong><small>${{ number_format($z['fee'], 2) }} · free over ${{ number_format(\App\Models\Order::FREE_SHIPPING_OVER) }}</small></span>
                        </label>
                    @endforeach
                </div>
                <label class="form-field"><span>Delivery notes (optional)</span>
                    <textarea name="notes" rows="2" maxlength="500" placeholder="Landmark, preferred time…">{{ old('notes') }}</textarea>
                </label>
            </fieldset>

            <fieldset class="checkout-panel">
                <legend><span>3</span> Payment</legend>
                <div class="choice-list">
                    <label class="choice">
                        <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod') required>
                        <span><strong>Cash on delivery</strong><small>Pay the rider in cash (USD or KHR) when your order arrives.</small></span>
                    </label>
                    <label class="choice">
                        <input type="radio" name="payment_method" value="aba" @checked(old('payment_method') === 'aba')>
                        <span><strong>ABA Pay / KHQR transfer</strong><small>We'll show payment details after you place the order. Your order ships once payment is confirmed.</small></span>
                    </label>
                </div>
                @error('payment_method')<em class="field-error">{{ $message }}</em>@enderror
            </fieldset>
        </div>

        <aside class="cart-summary checkout-summary">
            <h2>YOUR ORDER</h2>
            <ul class="mini-lines">
                @foreach ($lines as $line)
                    <li>
                        <span class="mini-thumb"><img src="{{ $line->product->imageUrl() }}" alt=""><b>{{ $line->qty }}</b></span>
                        <span>{{ $line->product->name }}@if ($line->size)<small>Size {{ $line->size }}</small>@endif</span>
                        <strong>${{ number_format($line->total, 2) }}</strong>
                    </li>
                @endforeach
            </ul>
            @include('partials.totals', ['totals' => $totals])
            <label class="terms-check">
                <input type="checkbox" name="terms" value="1" required @checked(old('terms'))>
                <span>I agree to the <a href="{{ route('pages.help') }}#terms" target="_blank">terms of sale</a> and <a href="{{ route('pages.help') }}#returns" target="_blank">return policy</a>.</span>
            </label>
            @error('terms')<em class="field-error">{{ $message }}</em>@enderror
            <button class="button button-red cart-checkout-button" type="submit">PLACE ORDER <span aria-hidden="true">→</span></button>
            <a class="cart-continue-link" href="{{ route('cart.index') }}">← BACK TO BAG</a>
        </aside>
    </form>
@endsection
