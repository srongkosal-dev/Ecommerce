@extends('layouts.app')

@section('title', 'Thank you for your order')
@section('main_class', 'cart-page page-width')

@section('content')
    <section class="order-success">
        <div class="success-icon" aria-hidden="true">✓</div>
        <p class="eyebrow">ORDER CONFIRMED</p>
        <h1>THANK YOU, {{ Str::upper(Str::before($order->customer_name, ' ')) }}!</h1>
        <p>Your order <strong>{{ $order->number }}</strong> has been placed. A confirmation has been sent to <strong>{{ $order->customer_email }}</strong>.</p>
    </section>

    @if ($order->payment_method === 'aba' && $order->payment_status === 'unpaid')
        <section class="payment-box" aria-labelledby="pay-title">
            <h2 id="pay-title">Complete your payment</h2>
            <p>Send <strong>${{ number_format((float) $order->total, 2) }}</strong> by ABA Pay or any KHQR banking app:</p>
            <dl class="spec-list">
                <dt>Account name</dt><dd>{{ config('shop.aba.account_name') }}</dd>
                <dt>Account number</dt><dd>{{ config('shop.aba.account_number') }}</dd>
                <dt>Reference</dt><dd><strong>{{ $order->number }}</strong></dd>
            </dl>
            <p class="muted">Please include the order number as the payment reference. We'll confirm and ship within one business day of receiving payment.</p>
        </section>
    @endif

    <div class="cart-layout">
        <section class="cart-items-panel">
            <div class="cart-items-heading"><h2>Items</h2></div>
            <div class="cart-items">
                @foreach ($order->items as $item)
                    <article class="cart-item order-item">
                        <div class="cart-item-image"><img src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt="" loading="lazy"></div>
                        <div class="cart-item-details">
                            <h2>{{ $item->product_name }}</h2>
                            <p>@if ($item->size)Size {{ $item->size }} · @endif Qty {{ $item->quantity }} × ${{ number_format((float) $item->price, 2) }}</p>
                        </div>
                        <strong class="cart-item-total">${{ number_format((float) $item->line_total, 2) }}</strong>
                    </article>
                @endforeach
            </div>
        </section>
        <aside class="cart-summary">
            <h2>SUMMARY</h2>
            @include('partials.order-totals', ['order' => $order])
            <h3 class="summary-sub">Delivering to</h3>
            <p class="address-block">{{ $order->customer_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }}<br>{{ $order->customer_phone }}</p>
            <h3 class="summary-sub">Payment</h3>
            <p class="address-block">{{ $order->paymentMethodLabel() }} · {{ $order->paymentStatusLabel() }}</p>
            @auth
                <a class="button button-red cart-checkout-button" href="{{ route('account.order', $order) }}">TRACK ORDER</a>
            @else
                <a class="button button-red cart-checkout-button" href="{{ route('register') }}">CREATE AN ACCOUNT</a>
            @endauth
            <a class="cart-continue-link" href="{{ route('shop') }}">CONTINUE SHOPPING <span aria-hidden="true">&#8599;</span></a>
        </aside>
    </div>
@endsection
