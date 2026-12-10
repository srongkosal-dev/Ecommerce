@extends('layouts.app')

@section('title', 'Your Bag')
@section('main_class', 'cart-page page-width')

@section('content')
    @include('partials.breadcrumb', ['items' => ['Your bag' => null]])
    <header class="cart-page-heading">
        <p class="eyebrow">YOUR SPOTSHOP BAG</p>
        <h1>YOUR BAG</h1>
    </header>

    @if ($lines->isEmpty())
        <section class="cart-empty-state">
            <div class="cart-empty-icon" aria-hidden="true">&#9633;</div>
            <p class="eyebrow">NOTHING IN YOUR BAG YET</p>
            <h2>Your bag is empty</h2>
            <p>Browse the shop and add a few items.</p>
            <a class="button button-red" href="{{ route('shop') }}">START SHOPPING</a>
        </section>
    @else
        @php($remaining = \App\Models\Order::FREE_SHIPPING_OVER - ($totals['subtotal'] - $totals['discount']))
        <div class="free-ship-meter">
            @if ($remaining > 0)
                <p>You're <strong>${{ number_format($remaining, 2) }}</strong> away from free delivery.</p>
            @else
                <p><strong>Nice! Your order ships free.</strong></p>
            @endif
            <i><b style="width: {{ min(100, round(($totals['subtotal'] - $totals['discount']) / \App\Models\Order::FREE_SHIPPING_OVER * 100)) }}%"></b></i>
        </div>

        <div class="cart-layout">
            <section class="cart-items-panel" aria-labelledby="cart-items-title">
                <div class="cart-items-heading">
                    <h2 id="cart-items-title">Your items ({{ $lines->sum('qty') }})</h2>
                    <form method="post" action="{{ route('cart.clear') }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="cart-clear-button">Clear bag</button>
                    </form>
                </div>
                <div class="cart-items">
                    @foreach ($lines as $line)
                        <article class="cart-item">
                            <a class="cart-item-image" href="{{ route('product.show', $line->product) }}">
                                <img src="{{ $line->product->imageUrl() }}" alt="{{ $line->product->name }}" loading="lazy">
                            </a>
                            <div class="cart-item-details">
                                <h2><a href="{{ route('product.show', $line->product) }}">{{ $line->product->name }}</a></h2>
                                <p>{{ $line->product->category->name }}@if ($line->size) · Size {{ $line->size }}@endif</p>
                                <strong>${{ number_format($line->price, 2) }}</strong>
                                @if ($line->product->stock <= 5)<p class="low-stock-note">Only {{ $line->product->stock }} left</p>@endif
                            </div>
                            <div class="cart-item-controls">
                                <form method="post" action="{{ route('cart.update', $line->key) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $line->qty - 1 }}">
                                    <button type="submit" aria-label="Remove one {{ $line->product->name }}">−</button>
                                </form>
                                <span aria-label="Quantity">{{ $line->qty }}</span>
                                <form method="post" action="{{ route('cart.update', $line->key) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="quantity" value="{{ $line->qty + 1 }}">
                                    <button type="submit" aria-label="Add one {{ $line->product->name }}" @disabled($line->qty >= min($line->product->stock, \App\Services\Cart::MAX_QTY))>+</button>
                                </form>
                                <form method="post" action="{{ route('cart.remove', $line->key) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cart-item-remove">Remove</button>
                                </form>
                            </div>
                            <strong class="cart-item-total">${{ number_format($line->total, 2) }}</strong>
                        </article>
                    @endforeach
                </div>
            </section>

            <aside class="cart-summary" aria-labelledby="cart-summary-title">
                <h2 id="cart-summary-title">ORDER SUMMARY</h2>
                @include('partials.totals', ['totals' => $totals, 'shippingNote' => 'Estimated for Phnom Penh. Final cost at checkout.'])

                @if ($totals['coupon'])
                    <form class="coupon-applied" method="post" action="{{ route('cart.coupon.remove') }}">
                        @csrf @method('DELETE')
                        <span>Code <strong>{{ $totals['coupon']->code }}</strong> ({{ $totals['coupon']->label() }})</span>
                        <button type="submit" class="text-button">Remove</button>
                    </form>
                @else
                    <form class="coupon-form" method="post" action="{{ route('cart.coupon.apply') }}">
                        @csrf
                        <label class="sr-only" for="coupon-code">Discount code</label>
                        <input id="coupon-code" name="code" placeholder="Discount code" value="{{ old('code') }}" maxlength="40" autocomplete="off">
                        <button type="submit" class="button button-dark">APPLY</button>
                    </form>
                    @error('code')<p class="field-error">{{ $message }}</p>@enderror
                    @if ($totals['coupon_error'])<p class="field-error">{{ $totals['coupon_error'] }}</p>@endif
                @endif

                <a class="button button-red cart-checkout-button" href="{{ route('checkout') }}">CHECKOUT <span aria-hidden="true">→</span></a>
                <a class="cart-continue-link" href="{{ route('shop') }}">CONTINUE SHOPPING <span aria-hidden="true">&#8599;</span></a>
                <p class="secure-note">🔒 Secure checkout · Cash on delivery or ABA Pay</p>
            </aside>
        </div>
    @endif
@endsection
