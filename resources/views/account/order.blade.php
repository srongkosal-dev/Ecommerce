@extends('layouts.app')

@section('title', 'Order '.$order->number)
@section('main_class', 'cart-page page-width account-page')

@section('content')
    @include('partials.breadcrumb', ['items' => ['My account' => route('account.index'), $order->number => null]])
    <header class="cart-page-heading">
        <p class="eyebrow">PLACED {{ Str::upper($order->created_at->format('M j, Y · H:i')) }}</p>
        <h1>ORDER {{ $order->number }}</h1>
    </header>

    @php($steps = ['pending', 'processing', 'shipped', 'delivered'])
    @if ($order->status === 'cancelled')
        <p class="flash flash-error">This order was cancelled.</p>
    @else
        <ol class="order-progress">
            @foreach ($steps as $step)
                <li @class(['is-done' => array_search($order->status, $steps) >= $loop->index])>{{ \App\Models\Order::STATUSES[$step] }}</li>
            @endforeach
        </ol>
    @endif

    <div class="cart-layout">
        <section class="cart-items-panel">
            <div class="cart-items-heading"><h2>Items</h2></div>
            <div class="cart-items">
                @foreach ($order->items as $item)
                    <article class="cart-item order-item">
                        <div class="cart-item-image"><img src="{{ asset($item->product_image ?: 'images/categories/football-boots.png') }}" alt="" loading="lazy"></div>
                        <div class="cart-item-details">
                            <h2>@if ($item->product)<a href="{{ route('product.show', $item->product) }}">{{ $item->product_name }}</a>@else{{ $item->product_name }}@endif</h2>
                            <p>@if ($item->size)Size {{ $item->size }} · @endif Qty {{ $item->quantity }} × ${{ number_format((float) $item->price, 2) }}</p>
                        </div>
                        <strong class="cart-item-total">${{ number_format((float) $item->line_total, 2) }}</strong>
                    </article>
                @endforeach
            </div>
        </section>
        <aside class="cart-summary">
            <h2>SUMMARY</h2>
            @include('partials.order-totals')
            <h3 class="summary-sub">Delivery</h3>
            <p class="address-block">{{ $order->customer_name }}<br>{{ $order->shipping_address }}<br>{{ $order->shipping_city }} · {{ $order->zoneLabel() }}<br>{{ $order->customer_phone }}</p>
            <h3 class="summary-sub">Payment</h3>
            <p class="address-block">{{ $order->paymentMethodLabel() }} · {{ $order->paymentStatusLabel() }}</p>
            @if ($order->payment_method === 'aba' && $order->payment_status === 'unpaid' && $order->status !== 'cancelled')
                <p class="address-block">Send ${{ number_format((float) $order->total, 2) }} to {{ config('shop.aba.account_name') }} ({{ config('shop.aba.account_number') }}) with reference <strong>{{ $order->number }}</strong>.</p>
            @endif
            @if ($order->status === 'pending')
                <form method="post" action="{{ route('account.order.cancel', $order) }}" onsubmit="return confirm('Cancel this order?')">
                    @csrf
                    <button class="button cart-checkout-button button-outline" type="submit">CANCEL ORDER</button>
                </form>
            @endif
            <a class="cart-continue-link" href="{{ route('pages.contact') }}">NEED HELP? CONTACT US</a>
        </aside>
    </div>
@endsection
